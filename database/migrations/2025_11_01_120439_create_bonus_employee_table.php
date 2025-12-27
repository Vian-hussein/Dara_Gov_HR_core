<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonus_employee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bonus_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->text('reason')->nullable();
            $table->string('issued_by')->nullable();
            $table->string('document_number')->nullable();
            $table->string('document_type')->nullable();
            $table->date('issuance_date')->nullable();
            $table->date('take_effect_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bonus_employee');
    }
};
