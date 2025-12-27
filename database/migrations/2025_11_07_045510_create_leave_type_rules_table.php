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
        Schema::create('leave_type_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leave_type_id')->constrained('leave_types')->cascadeOnDelete();
            $table->foreignId('assignment_type_id')->nullable()->constrained('assignment_types')->nullOnDelete();
            $table->integer('min_years_service')->default(0);
            $table->integer('max_years_service')->nullable();
            $table->integer('min_age')->nullable();
            $table->integer('max_age')->nullable();
            $table->integer('annual_quota_days');
            $table->decimal('paid_ratio', 5, 2)->default(1.00);
            $table->timestamps();

            // Ensure unique rules per leave type, assignment type, years of service, and age range
            // NULL assignment_type_id means "all assignment types"
            $table->unique(['leave_type_id', 'assignment_type_id', 'min_years_service', 'min_age'], 'leave_assign_years_age_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_type_rules');
    }
};
