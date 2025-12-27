<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('change_employee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('change_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('from_salary_value', 15, 2)->nullable();
            $table->decimal('to_salary_value', 15, 2)->nullable();
            $table->string('document_type')->nullable();
            $table->string('document_number')->nullable();
            $table->date('issuance_date')->nullable();
            $table->date('take_place_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('change_employee');
    }
};
