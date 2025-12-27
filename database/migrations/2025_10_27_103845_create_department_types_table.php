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
       Schema::create('department_types', function (Blueprint $table) {
    $table->id();

    $table->string('name_ar');    // Arabic name: مديرية, دائرة...
    $table->string('name_en');    // English: Directorate, Division...
    $table->string('code')->nullable(); // Short code if needed

    // Hierarchy: مديرية = 1, دائرة = 2...
    $table->unsignedInteger('hierarchy_level');

    // Which type can contain this type
    $table->foreignId('parent_type_id')
        ->nullable()
        ->constrained('department_types')
        ->nullOnDelete();

    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('department_types');
    }
};
