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
        Schema::create('attendance_events', function (Blueprint $table) {
            $table->id();

            $table->string('email')->nullable();

            // clock_in | clock_out
            $table->enum('type', ['clock_in', 'clock_out']);

            // Exact timestamp sent from the clock app
            $table->timestamp('occurred_at');

            // Optional metadata
            $table->string('source')->nullable();       // mobile, web, device
            $table->string('device_id')->nullable();    // biometric / tablet id
            $table->ipAddress('ip_address')->nullable();

            // Safety & auditing
            $table->boolean('is_manual')->default(false); // admin correction
            $table->foreignId('created_by')->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Foreign key constraint on email referencing employees.email
            $table->foreign('email')
                ->references('email')
                ->on('employees')
                ->cascadeOnDelete();

            // Indexes for performance
            $table->index(['email', 'occurred_at']);
            $table->index('occurred_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_events');
    }
};
