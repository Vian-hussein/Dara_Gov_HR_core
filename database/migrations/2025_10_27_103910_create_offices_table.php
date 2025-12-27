<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('department_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('code')->unique()->nullable();
            $table->string('location');
            $table->string('building')->nullable();
            $table->string('floor')->nullable();

            $table->integer('capacity')->nullable();

            $table->foreignId('manager_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->enum('status', ['active', 'inactive', 'closed'])
                ->default('active');

            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('offices');
    }
};
