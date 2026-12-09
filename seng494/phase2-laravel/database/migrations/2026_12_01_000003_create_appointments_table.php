<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            // A doctor with appointments cannot be deleted (restrict).
            $table->foreignId('doctor_id')->constrained()->restrictOnDelete();
            // The account that made the booking.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('patient_name', 100);
            $table->string('patient_phone', 20);
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->string('reason')->nullable();
            $table->string('status', 20)->default('scheduled');
            $table->timestamps();

            // One booking per doctor per time slot.
            $table->unique(['doctor_id', 'appointment_date', 'appointment_time'], 'doctor_slot_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
