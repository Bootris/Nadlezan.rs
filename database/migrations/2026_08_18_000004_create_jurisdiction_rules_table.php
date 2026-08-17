<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurisdiction_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('object_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('zone_id')->nullable()->constrained()->nullOnDelete(); // null = whole city
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->text('legal_basis')->nullable();
            $table->string('legal_source_url')->nullable();
            $table->string('legal_source_ref')->nullable(); // e.g. "Sl. list Grada Niša 45/2023, čl. 12"
            $table->string('confidence')->default('unverified'); // verified_legal|verified_practice|unverified
            $table->integer('priority')->default(0); // higher wins on overlap
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index(['object_type_id', 'zone_id', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurisdiction_rules');
    }
};
