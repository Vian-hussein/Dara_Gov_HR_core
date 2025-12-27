<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();
            $table->string('country', 100);
            $table->string('city', 100);
            $table->string('street');
            $table->string('postal_code', 50)->nullable();
            $table->string('additional_info', 255)->nullable();
            $table->enum('type', ['permanent', 'temporary', 'home', 'work', 'postal']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
