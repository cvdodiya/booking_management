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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->restrictOnDelete(); // doctor
            $table->foreignId('treatment_id')->nullable()->constrained()->nullOnDelete();

            $table->string('treatment_title');
            $table->unsignedSmallInteger('treatment_duration'); // snapshot in minutes
            $table->decimal('treatment_price', 10, 2); // snapshot in USD

            $table->string('patient_name');
            $table->string('patient_email');
            $table->string('patient_phone_number');

            $table->dateTime('start_date_time');
            $table->dateTime('end_date_time');

            $table->boolean('is_cancelled')->default(false)->index();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'start_date_time']);
            $table->index(['treatment_id', 'start_date_time']);
            $table->index(['start_date_time', 'end_date_time']);
            $table->index(['patient_name']);
            $table->index(['patient_email']);
            $table->index(['patient_phone_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
