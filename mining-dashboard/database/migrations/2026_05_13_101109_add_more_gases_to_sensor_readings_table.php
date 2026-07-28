<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::table('sensor_readings', function (Blueprint $table) {

            $table->float('humidity')->nullable();

            $table->float('pressure')->nullable();

            $table->float('air_quality')->nullable();

            $table->float('h2s')->nullable();

            $table->float('co2')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('sensor_readings', function (Blueprint $table) {

            $table->dropColumn([
                'humidity',
                'pressure',
                'air_quality',
                'h2s',
                'co2'
            ]);

        });
    }
};
