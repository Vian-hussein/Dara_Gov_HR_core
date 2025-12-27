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
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->enum('type', [
                'id_card', 'passport', 'contract', 'medical_report', 
                'degree', 'certificate', 'clearance', 'resignation', 'other'
            ]);
            $table->string('title');
            $table->string('document_number')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('file_path'); // Store file location
            $table->string('file_type'); // pdf, jpg, etc.
            $table->boolean('requires_renewal')->default(false);
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();

            $table->index(['employee_id', 'type']);
            $table->index('expiry_date'); // For expiry alerts
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_documents');
    }
};
