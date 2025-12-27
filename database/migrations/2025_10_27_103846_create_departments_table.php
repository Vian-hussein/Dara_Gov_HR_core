<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
     Schema::create('departments', function (Blueprint $table) {
    $table->id();

    $table->string('name');
    $table->string('code')->unique();

    // Relation to type (مديرية, دائرة, شعبة…)
    $table->foreignId('department_type_id')
        ->constrained('department_types')
        ->cascadeOnDelete();

    // used to build real hierarchical structure
    $table->foreignId('parent_id')
        ->nullable()
        ->constrained('departments')
        ->nullOnDelete();

    $table->string('location')->nullable();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);

    $table->timestamps();
    $table->softDeletes();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
