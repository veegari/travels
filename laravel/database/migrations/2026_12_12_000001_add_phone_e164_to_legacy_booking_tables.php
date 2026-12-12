<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The legacy booking tables store phone values in SMALLINT columns.
     * Keep the legacy fields, widen the country selector, and add a full international number.
     */
    public function up(): void
    {
        foreach (['hotels_bookings', 'tours_bookings', 'cars_bookings'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->unsignedSmallInteger('phone_country_code')->change();
                $table->string('phone_e164', 32)->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['hotels_bookings', 'tours_bookings', 'cars_bookings'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn('phone_e164');
            });
        }
    }
};
