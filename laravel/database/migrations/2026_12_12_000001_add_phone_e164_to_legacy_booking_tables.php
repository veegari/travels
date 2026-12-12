<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The legacy booking tables use narrow numeric contact fields and several
     * undersized hotel fields. Widen these without dropping existing values.
     */
    public function up(): void
    {
        foreach (['hotels_bookings', 'tours_bookings', 'cars_bookings'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->unsignedSmallInteger('phone_country_code')->change();
                $table->string('phone', 32)->change();
                $table->string('email', 225)->change();
                $table->string('address', 500)->change();
                $table->string('country', 100)->change();
                $table->string('phone_e164', 32)->nullable();
            });
        }

        Schema::table('hotels_bookings', function (Blueprint $table): void {
            $table->string('hotel_id', 64)->change();
            $table->string('hotel_phone', 64)->change();
            $table->string('hotel_email', 254)->change();
            $table->string('hotel_website', 255)->change();
            $table->string('hotel_name', 255)->change();
            $table->text('room_data')->change();
        });
    }

    public function down(): void
    {
        Schema::table('hotels_bookings', function (Blueprint $table): void {
            $table->smallInteger('hotel_id')->change();
            $table->integer('hotel_phone')->change();
            $table->string('hotel_email', 50)->change();
            $table->string('hotel_website', 50)->change();
            $table->string('hotel_name', 100)->change();
            $table->string('room_data', 500)->change();
        });

        foreach (['hotels_bookings', 'tours_bookings', 'cars_bookings'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->tinyInteger('phone_country_code')->change();
                $table->smallInteger('phone')->change();
                $table->string('email', 50)->change();
                $table->string('address', 250)->change();
                $table->string('country', 50)->change();
                $table->dropColumn('phone_e164');
            });
        }
    }
};
