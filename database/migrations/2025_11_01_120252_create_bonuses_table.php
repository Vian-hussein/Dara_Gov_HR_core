<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('bonuses', function (Blueprint $table) {
    $table->id();

    $table->string('title');                   // اسم المكافأة
    $table->text('description')->nullable();   // شرح المكافأة

    // Legal reference for the RULE (not the per-employee decision)
    $table->string('legal_document')->nullable();
    $table->date('legal_issuance_date')->nullable();

    $table->boolean('is_active')->default(true);

    $table->timestamps();
    $table->softDeletes();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('bonuses');
    }
};
