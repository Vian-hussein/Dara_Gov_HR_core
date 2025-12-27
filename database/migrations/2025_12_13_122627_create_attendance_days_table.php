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
        Schema::create('attendance_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'holiday', 'leave', 'partial'])->default('present');
            $table->boolean('accountable')->default(true);
            $table->integer('worked_minutes')->nullable();
            $table->integer('expected_minutes')->nullable();
            $table->integer('leave_minutes')->nullable();
            $table->integer('absence_minutes')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Add unique constraint to prevent duplicate attendance records for same employee and date
            $table->unique(['employee_id', 'date']);

            // Add index for faster queries by date and status
            $table->index('date');
            $table->index('status');
            $table->index(['employee_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_days');
    }
};
