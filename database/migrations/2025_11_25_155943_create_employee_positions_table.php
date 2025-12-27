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
        Schema::create('employee_positions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('office_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assignment_type_id')->constrained()->cascadeOnDelete();

            // Status flags
            $table->boolean('is_current')->default(true);
            $table->boolean('is_primary')->default(false);
   

            // Dates
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Legal documents
            $table->string('document_number')->nullable();
            $table->string('document_type')->nullable();
            $table->date('issuance_date')->nullable();
            $table->date('effective_date')->nullable();

            // Optional override
            $table->string('title_override')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['employee_id', 'is_current']);
            $table->index('start_date');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_positions');
    }
};
