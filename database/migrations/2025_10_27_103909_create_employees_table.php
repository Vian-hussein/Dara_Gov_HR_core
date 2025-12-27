<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manager_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('mother_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->string('national_id')->unique();  // الرقم الوطني
            $table->string('personal_id')->unique()->nullable();  // الرقم الذاتي (الرقم الإداري)
            $table->string('email')->unique()->nullable();
            $table->string('phone')->nullable();  // رقم الهاتف
            $table->date('birth_date');
            $table->unsignedBigInteger('insurance_number')->unique()->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('civil_registry_place')->nullable(); // المحل
            $table->string('civil_registry_number')->nullable(); // الخانة
            $table->enum('gender', ['male', 'female']);
            $table->date('hire_date')->nullable();         // HR or contract approval date
            $table->date('start_date')->nullable();        // First working day
            $table->enum('status', ['active', 'inactive', 'on_leave', 'retired', 'terminated'])->default('active');
            $table->integer('required_working_minutes')->default(360);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
