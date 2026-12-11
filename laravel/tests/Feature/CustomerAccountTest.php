<?php

namespace Tests\Feature;

use App\Models\LegacyUser;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('user_id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone_country_code')->nullable();
            $table->string('phone')->nullable();
            $table->string('email_code')->nullable();
            $table->string('password');
            $table->string('status')->default('0');
            $table->string('currency_id');
            $table->string('user_type')->nullable();
            $table->dateTime('created_at')->nullable();
        });

        Schema::create('currencies', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->boolean('default')->default(false);
        });

        DB::table('currencies')->insert([
            'name' => 'USD',
            'default' => true,
        ]);
    }

    public function test_customer_can_register_and_receives_an_activation_message(): void
    {
        Mail::shouldReceive('raw')->once();

        $response = $this->post(route('customer.signup.submit'), [
            'first_name' => 'Asha',
            'last_name' => 'Mushi',
            'phone_country_code' => '1',
            'phone' => '+255 712 345 678',
            'user_email' => 'ASHA@example.test',
            'password' => 'strong-password',
        ]);

        $response->assertRedirect(route('customer.signup.success'));

        $this->assertDatabaseHas('users', [
            'first_name' => 'Asha',
            'email' => 'asha@example.test',
            'status' => '0',
            'currency_id' => 'USD',
            'user_type' => 'Customer',
        ]);

        $user = LegacyUser::query()->where('email', 'asha@example.test')->firstOrFail();
        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $user->email_code);
        $this->assertTrue(\\Illuminate\\Support\\Facades\\Hash::check('strong-password', $user->password));
    }

    public function test_duplicate_customer_email_is_rejected(): void
    {
        LegacyUser::query()->create([
            'user_id' => '20261211123456123',
            'first_name' => 'Existing',
            'last_name' => 'Customer',
            'email' => 'taken@example.test',
            'password' => md5('password123'),
            'status' => '1',
            'currency_id' => 'USD',
            'user_type' => 'Customer',
        ]);

        $response = $this->from(route('customer.signup'))->post(route('customer.signup.submit'), [
            'first_name' => 'Asha',
            'last_name' => 'Mushi',
            'phone_country_code' => '1',
            'phone' => '712345678',
            'user_email' => 'taken@example.test',
            'password' => 'strong-password',
        ]);

        $response->assertRedirect(route('customer.signup'));
        $response->assertSessionHasErrors('user_email');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_customer_activation_changes_only_a_matching_pending_account(): void
    {
        $user = LegacyUser::query()->create([
            'user_id' => '20261211123456124',
            'first_name' => 'Asha',
            'last_name' => 'Mushi',
            'email' => 'pending@example.test',
            'email_code' => '123456',
            'password' => md5('password123'),
            'status' => '0',
            'currency_id' => 'USD',
            'user_type' => 'Customer',
        ]);

        $this->get(route('customer.activation', [
            'user_id' => $user->user_id,
            'email_code' => '000000',
        ]))->assertOk()->assertViewHas('activated', false);

        $this->assertSame('0', $user->fresh()->status);

        $this->get(route('customer.activation', [
            'user_id' => $user->user_id,
            'email_code' => '123456',
        ]))->assertOk()->assertViewHas('activated', true);

        $this->assertSame('1', $user->fresh()->status);
    }

    public function test_customer_can_login_with_a_legacy_md5_password_and_reach_dashboard(): void
    {
        $user = LegacyUser::query()->create([
            'user_id' => '20261211123456125',
            'first_name' => 'Asha',
            'last_name' => 'Mushi',
            'email' => 'active@example.test',
            'password' => md5('password123'),
            'status' => '1',
            'currency_id' => 'USD',
            'user_type' => 'Customer',
        ]);

        $this->post(route('customer.login.submit'), [
            'email' => 'active@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticatedAs($user->fresh());
        $this->assertNotSame(md5('password123'), $user->fresh()->password);
    }

    public function test_pending_customer_cannot_login(): void
    {
        LegacyUser::query()->create([
            'user_id' => '20261211123456126',
            'first_name' => 'Pending',
            'last_name' => 'Customer',
            'email' => 'pending-login@example.test',
            'password' => md5('password123'),
            'status' => '0',
            'currency_id' => 'USD',
            'user_type' => 'Customer',
        ]);

        $this->from(route('customer.login'))->post(route('customer.login.submit'), [
            'email' => 'pending-login@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('customer.login'))->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('customer.dashboard'))->assertRedirect(route('customer.login'));
    }
}
