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
        Schema::create(

            'ai_predictions',

            function (Blueprint $table)
            {

                $table->id();

                // ============================================
                // LINK TO SENSOR READING
                // ============================================

                $table->unsignedBigInteger('sensor_id');

                // ============================================
                // AI OUTPUTS
                // ============================================

                $table->string('current_condition');

                $table->string('anomaly_status');

                $table->float('anomaly_score');

                $table->string('future_prediction');

                $table->integer('risk_percent');

                // ============================================
                // TIMESTAMPS
                // ============================================

                $table->timestamps();

                // ============================================
                // FOREIGN KEY
                // ============================================

                $table->foreign('sensor_id')

                    ->references('id')

                    ->on('sensor_readings')

                    ->onDelete('cascade');
            }
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_predictions');
    }
};