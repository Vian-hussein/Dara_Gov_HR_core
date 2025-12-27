<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete(); // DIRECT link
            $table->foreignId('spouse_id')->nullable()->constrained()->nullOnDelete(); // Optional
            $table->string('name');
            $table->string('national_id')->nullable();
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->boolean('is_dependent')->default(true); // For allowances
            $table->string('education_level')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
