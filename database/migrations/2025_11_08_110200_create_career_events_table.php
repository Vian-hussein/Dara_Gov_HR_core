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
        Schema::create('career_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('event_type'); // e.g., 'promotion', 'transfer', 'assignment', 'leave'
            $table->string('source_table'); // which table caused the event
            $table->unsignedBigInteger('source_id'); // id in that table
            $table->date('event_date');
            $table->string('document_number')->nullable();
            $table->string('document_type')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes for better query performance
            $table->index(['employee_id', 'event_date']);
            $table->index(['source_table', 'source_id']);
            $table->index('event_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_events');
    }
};
