<?php

namespace App\\Services\\HotelSuppliers;

use App\\Models\\HotelBooking;
use App\\Models\\LegacyTransaction;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * Coordinates a verified customer payment with one external hotel reservation.
 *
 * Call confirmPayment() only after the payment gateway has independently
 * verified the payment. Supplier requests use the stable booking reference as
 * their idempotency key. Ambiguous provider outcomes are never auto-retried.
 */
class HotelSupplierBookingService
{
    public function __construct(private readonly HotelSupplierRegistry $suppliers)
    {
    }

    public function confirmPayment(string $bookingReference, array $payment): array
    {
        $this->assertVerifiedPayment($payment);

        $booking = DB::transaction(function () use ($bookingReference, $payment): HotelBooking {
            $booking = HotelBooking::query()
                ->where('booking_ref_no', $bookingReference)
                ->lockForUpdate()
                ->first();

            if (! $booking) {
                throw new InvalidArgumentException('The hotel booking could not be found.');
            }

            if ((string) $booking->supplier === 'hotels' || $this->isManagedInventory($booking)) {
                throw new InvalidArgumentException('This booking does not use an external hotel supplier.');
            }

            $data = $this->bookingData($booking);
            $state = (string) ($data['supplier_booking_status'] ?? 'awaiting_payment');

            if ((string) $booking->payment_status === 'paid') {
                if ((string) ($booking->transaction_id ?? '') !== (string) $payment['transaction_id']) {
                    throw new InvalidArgumentException('This booking has already been paid using another transaction.');
                }

                if (in_array($state, ['confirmed', 'pending', 'processing', 'unknown'], true)) {
                    return $booking;
                }
            } else {
                if ((string) $booking->booking_status !== 'pending') {
                    throw new InvalidArgumentException('Only pending hotel bookings can be paid.');
                }

                $this->assertPaymentMatchesBooking($booking, $payment);
                $this->recordTransaction($booking, $payment);

                $booking->payment_status = 'paid';
                $booking->payment_gateway = (string) $payment['gateway'];
                $booking->transaction_id = (string) $payment['transaction_id'];
                $data['supplier_booking_status'] = 'processing';
                $data['supplier_booking_attempt_key'] = (string) $booking->booking_ref_no;
                $data['payment_confirmed_at'] = now()->toIso8601String();
                $booking->booking_data = json_encode($data, JSON_THROW_ON_ERROR);
                $booking->save();
            }

            if ($state === 'failed') {
                // A definitive provider rejection may be retried manually. The
                // same stable key is reused, so an idempotent provider won't
                // create a second reservation if it accepted the first attempt.
                $data['supplier_booking_status'] = 'processing';
                $data['supplier_booking_retry_at'] = now()->toIso8601String();
                $booking->booking_data = json_encode($data, JSON_THROW_ON_ERROR);
                $booking->save();
            }

            return $booking;
        });

        $data = $this->bookingData($booking);
        $state = (string) ($data['supplier_booking_status'] ?? 'awaiting_payment');
        if (in_array($state, ['confirmed', 'pending', 'processing', 'unknown'], true)) {
            return $this->result($booking, $state);
        }

        return $this->submitToSupplier($booking);
    }

    private function submitToSupplier(HotelBooking $booking): array
    {
        $data = $this->bookingData($booking);
        $supplier = strtolower((string) $booking->supplier);
        $nativePayload = $data['supplier_booking_data'] ?? null;

        if (! is_array($nativePayload)) {
            return $this->storeOutcome($booking, [
                'status' => 'failed',
                'error' => 'The saved supplier booking payload is missing or invalid.',
                'raw_response' => null,
                'pnr' => null,
            ]);
        }

        try {
            $response = $this->suppliers->get($supplier)->book(
                $nativePayload,
                (string) $booking->booking_ref_no,
            );
            $status = strtolower((string) ($response['status'] ?? 'unknown'));
            if (! in_array($status, ['confirmed', 'pending', 'failed'], true)) {
                $status = 'unknown';
            }

            return $this->storeOutcome($booking, [
                'status' => $status,
                'pnr' => isset($response['pnr']) ? (string) $response['pnr'] : null,
                'raw_response' => $response['raw_response'] ?? $response,
                'error' => isset($response['error']) ? (string) $response['error'] : null,
            ]);
        } catch (Throwable $exception) {
            // A timeout or connection loss does not prove that the supplier
            // rejected the booking. Mark unknown and require reconciliation.
            report($exception);

            return $this->storeOutcome($booking, [
                'status' => 'unknown',
                'pnr' => null,
                'raw_response' => null,
                'error' => 'The supplier outcome is unknown. Reconcile this booking before retrying.',
            ]);
        }
    }

    private function storeOutcome(HotelBooking $booking, array $outcome): array
    {
        return DB::transaction(function () use ($booking, $outcome): array {
            $locked = HotelBooking::query()
                ->where('booking_id', $booking->booking_id)
                ->lockForUpdate()
                ->firstOrFail();
            $data = $this->bookingData($locked);
            $current = (string) ($data['supplier_booking_status'] ?? 'processing');

            // A late duplicate response must never downgrade a confirmed booking.
            if ($current === 'confirmed') {
                return $this->result($locked, 'confirmed');
            }

            $status = $outcome['status'];
            $data['supplier_booking_status'] = $status;
            $data['supplier_booking_response'] = $outcome['raw_response'];
            $data['supplier_booking_error'] = $outcome['error'];
            $data['supplier_booking_updated_at'] = now()->toIso8601String();
            $locked->booking_data = json_encode($data, JSON_THROW_ON_ERROR);
            $locked->booking_status = match ($status) {
                'confirmed' => 'confirmed',
                'failed' => 'failed',
                default => 'pending',
            };
            if ($outcome['pnr'] !== null) {
                $locked->pnr = $outcome['pnr'];
            }
            if (Schema::hasColumn('hotels_bookings', 'booking_response')) {
                $locked->booking_response = json_encode($outcome['raw_response'], JSON_THROW_ON_ERROR);
            }
            if (Schema::hasColumn('hotels_bookings', 'error_response')) {
                $locked->error_response = $outcome['error'];
            }
            $locked->save();

            return $this->result($locked, $status);
        });
    }

    private function assertVerifiedPayment(array $payment): void
    {
        if (($payment['verified'] ?? false) !== true) {
            throw new InvalidArgumentException('A verified payment confirmation is required.');
        }

        foreach (['transaction_id', 'gateway', 'amount', 'currency'] as $field) {
            if (! isset($payment[$field]) || $payment[$field] === '') {
                throw new InvalidArgumentException("The verified payment is missing {$field}.");
            }
        }

        if (! is_numeric($payment['amount']) || (float) $payment['amount'] <= 0
            || ! preg_match('/^[A-Z]{3}$/', strtoupper((string) $payment['currency']))) {
            throw new InvalidArgumentException('The verified payment amount or currency is invalid.');
        }
    }

    private function assertPaymentMatchesBooking(HotelBooking $booking, array $payment): void
    {
        $expectedAmount = (float) str_replace(',', '', (string) $booking->price_markup);
        $expectedCurrency = strtoupper((string) $booking->currency_markup);
        if (abs($expectedAmount - (float) $payment['amount']) > 0.01
            || $expectedCurrency !== strtoupper((string) $payment['currency'])) {
            throw new InvalidArgumentException('The verified payment does not match the hotel booking total.');
        }
    }

    private function recordTransaction(HotelBooking $booking, array $payment): void
    {
        if (! Schema::hasTable('transactions')) {
            return;
        }

        $transactionId = (string) $payment['transaction_id'];
        if (Schema::hasColumn('transactions', 'trx_id')
            && LegacyTransaction::query()->where('trx_id', $transactionId)->exists()) {
            throw new InvalidArgumentException('This payment transaction has already been recorded.');
        }

        $attributes = [
            'description' => 'Payment for Invoice '.$booking->booking_ref_no,
            'user_id' => (string) $booking->user_id,
            'trx_id' => $transactionId,
            'type' => 'purchase',
            'date' => now()->toDateString(),
            'amount' => (string) $payment['amount'],
            'payment_gateway' => (string) $payment['gateway'],
            'currency' => strtoupper((string) $payment['currency']),
        ];
        $columns = array_filter($attributes, fn ($value, $column) => Schema::hasColumn('transactions', $column), ARRAY_FILTER_USE_BOTH);
        if (isset($columns['trx_id'])) {
            LegacyTransaction::query()->forceCreate($columns);
        }
    }

    private function bookingData(HotelBooking $booking): array
    {
        $data = $booking->booking_data;
        if (is_string($data)) {
            $data = json_decode($data, true);
        }

        return is_array($data) ? $data : [];
    }

    private function isManagedInventory(HotelBooking $booking): bool
    {
        $data = $this->bookingData($booking);

        return ! empty($data['managed_inventory'])
            || ($data['source'] ?? null) === 'hotel_twc_managed_inventory';
    }

    private function result(HotelBooking $booking, string $status): array
    {
        $data = $this->bookingData($booking);

        return [
            'booking_reference' => (string) $booking->booking_ref_no,
            'payment_status' => (string) $booking->payment_status,
            'booking_status' => (string) $booking->booking_status,
            'supplier_booking_status' => $status,
            'supplier_reference' => $booking->pnr,
            'idempotency_key' => (string) ($data['supplier_booking_attempt_key'] ?? $booking->booking_ref_no),
        ];
    }
}