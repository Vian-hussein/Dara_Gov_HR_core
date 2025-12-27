<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('changes', function (Blueprint $table) {
            $table->id();

            // Type of change (promotion, transfer, leave, etc.)
            $table->string("type");

            // General metadata
            $table->string('name')->nullable(); // short title or summary
            $table->text('description')->nullable();

            // Administrative info
            $table->string('document_type')->nullable(); // e.g. قرار، بلاغ، أمر إداري
            $table->string('document_number')->nullable();
            $table->date('issuance_date')->nullable();   // تاريخ صدور القرار
            $table->date('take_effect_date')->nullable();// تاريخ التنفيذ

            // References
            $table->foreignId('classification_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();

            // Salary impact
            $table->boolean('salary_modification')->default(false);
            $table->decimal('new_salary_base', 10, 2)->nullable();

            // Administrative data
            $table->string('issued_by')->nullable(); // directorate or HR authority
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('changes');
    }
};
