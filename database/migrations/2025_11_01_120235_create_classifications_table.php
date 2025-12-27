<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('classifications')->nullOnDelete();
            $table->string('name', 255);
            $table->string('code', 50)->unique();
            $table->integer('hierarchy_level')->default(1);
            $table->decimal('base_salary', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('legal_document_number', 100)->nullable();
            $table->enum('legal_document_type', ['law', 'decree', 'decision', 'instruction', 'other'])->nullable();
            $table->date('legal_issuance_date')->nullable();
            $table->date('effective_date')->nullable();
            $table->string('legal_source_url', 255)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('parent_id');
            $table->index('hierarchy_level');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classifications');
    }
};
