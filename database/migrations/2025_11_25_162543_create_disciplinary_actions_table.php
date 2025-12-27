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
        Schema::create('disciplinary_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['warning', 'suspension', 'fine', 'dismissal']);
            $table->date('incident_date');
            $table->text('description');
            $table->string('violation_code')->nullable(); // Law reference
            $table->decimal('fine_amount', 10, 2)->nullable();
            $table->integer('suspension_days')->nullable();
            $table->string('decision_number')->nullable();
            $table->foreignId('issued_by')->constrained('users');
            $table->enum('status', ['active', 'appealed', 'cancelled'])->default('active');
            $table->timestamps();

            // Indexes
            $table->index(['employee_id', 'status']);
            $table->index('incident_date');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disciplinary_actions');
    }
};
