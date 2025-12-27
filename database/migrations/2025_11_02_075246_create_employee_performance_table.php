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
        Schema::create('employee_performance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('month'); // Format: 'YYYY-MM'
            $table->integer('total_services_completed')->default(0);
            $table->decimal('average_completion_time', 5, 2)->nullable();
            $table->decimal('average_feedback_score', 3, 2)->nullable();
            $table->decimal('bonus_earned', 10, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();

            // Indexes for frequently queried columns
            $table->index('employee_id');
            $table->index('month');
            $table->unique(['employee_id', 'month']); // Ensure one record per employee per month
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_performance');
    }
};
