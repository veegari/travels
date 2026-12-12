<?php

namespace App\Http\Controllers\Admin;

use App\Models\FlightBooking;
use App\Repositories\LegacyBookingRepository;
use App\Services\HotelSuppliers\HotelSupplierBookingService;
use App\Services\ModuleSuppliers\ModuleSupplierBookingService;
use App\Services\SupplierBookingReconciliationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use InvalidArgumentException;
use LogicException;

class BookingController extends \Illuminate\Routing\Controller
{
    public function index(Request $request, LegacyBookingRepository $bookings): View
    {
        $this->authorizeStaff('viewAny', FlightBooking::class);

        $filters = $request->validate([
            'reference' => ['nullable', 'string', 'max:100'],
            'module' => ['nullable', 'in:flights,hotels,tours,cars'],
            'booking_status' => ['nullable', 'in:pending,confirmed,cancelled,failed'],
            'payment_status' => ['nullable', 'in:paid,unpaid,refunded,failed'],
            'supplier_booking_status' => ['nullable', 'in:not_recorded,not_required,awaiting_payment,processing,confirmed,pending,failed,unknown'],
            'supplier' => ['nullable', 'string', 'max:100'],
            'booking_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $all = $bookings->forAdmin($filters);
        $perPage = 25;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = $all->forPage($page, $perPage)->values();
        $paginator = new LengthAwarePaginator(
            $items,
            $all->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.bookings.index', [
            'bookings' => $paginator,
            'filters' => $filters,
            'summary' => [
                'total' => $all->count(),
                'paid' => $all->where('payment_status', 'paid')->count(),
                'awaitingSupplier' => $all->filter(fn ($booking) => in_array(
                    $this->bookingData($booking)['supplier_booking_status'] ?? '',
                    ['processing', 'pending', 'unknown'],
                    true
                ))->count(),
                'supplierFailed' => $all->filter(fn ($booking) => ($this->bookingData($booking)['supplier_booking_status'] ?? '') === 'failed')->count(),
            ],
        ]);
    }

    public function show(string $module, string $reference, LegacyBookingRepository $bookings, SupplierBookingReconciliationService $reconciliation): View
    {
        $this->authorizeStaff('viewAny', FlightBooking::class);
        abort_unless(in_array($module, ['flights', 'hotels', 'tours', 'cars'], true), 404);

        $booking = $bookings->findForAdmin($module, $reference);
        Gate::authorize('view', $booking);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'module' => $module,
            'bookingData' => $this->bookingData($booking),
            'userData' => $this->decodeArray($booking->user_data ?? null),
            'guestData' => $this->decodeArray($booking->guest ?? null),
            'canRetry' => Gate::allows('update', $booking),
            'canReconcile' => Gate::allows('update', $booking) && $reconciliation->canReconcile($module, $reference),
            'auditEvents' => Schema::hasTable('booking_audit_events')
                ? DB::table('booking_audit_events')->where('module', $module)->where('booking_reference', $reference)->orderByDesc('created_at')->orderByDesc('id')->limit(100)->get()
                : collect(),
        ]);
    }

    public function retrySupplier(
        string $module,
        string $reference,
        LegacyBookingRepository $bookings,
        HotelSupplierBookingService $hotelBookings,
        ModuleSupplierBookingService $moduleBookings,
    ): RedirectResponse {
        $this->authorizeStaff('viewAny', FlightBooking::class);
        abort_unless(in_array($module, ['flights', 'hotels', 'tours', 'cars'], true), 404);

        $booking = $bookings->findForAdmin($module, $reference);
        Gate::authorize('update', $booking);

        try {
            $result = $module === 'hotels'
                ? $hotelBookings->retryFailedBooking($reference)
                : $moduleBookings->retryFailedBooking($module, $reference);
        } catch (InvalidArgumentException|LogicException $exception) {
            return back()->withErrors(['supplier' => $exception->getMessage()]);
        }

        $status = $result['supplier_booking_status'] ?? 'unknown';
        $message = match ($status) {
            'confirmed' => 'Supplier booking confirmed successfully.',
            'pending', 'processing' => 'Supplier booking is still awaiting confirmation. Check again later.',
            'unknown' => 'The supplier outcome is unknown. Reconcile with the supplier before attempting another submission.',
            default => 'The supplier booking remains unsuccessful. Review the supplier response before retrying.',
        };

        return redirect()->route('admin.bookings.show', [$module, $reference])->with('status', $message);
    }

    private function authorizeStaff(string $ability, mixed $arguments): void
    {
        abort_unless(Auth::check() && Auth::user()->user_type !== 'Customer', 403);
        Gate::authorize($ability, $arguments);
    }

    private function bookingData(object $booking): array
    {
        return $this->decodeArray($booking->booking_data ?? null);
    }

    private function decodeArray(mixed $value): array
    {
        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        return is_array($value) ? $value : [];
    }
}
