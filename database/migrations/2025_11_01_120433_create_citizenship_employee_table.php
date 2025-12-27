<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizenship_employee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('citizenship_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['by_birth', 'by_naturalization', 'residency'])->default('by_birth');
            $table->date('acquisition_date')->nullable();
            $table->string('passport_number')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizenship_employee');
    }
};
