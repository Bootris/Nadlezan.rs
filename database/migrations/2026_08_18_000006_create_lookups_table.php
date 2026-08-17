<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lookups', function (Blueprint $table) {
            $table->id();
            $table->string('input_type'); // picker|text|photo
            $table->text('raw_input')->nullable();
            $table->foreignId('resolved_object_type_id')->nullable()->constrained('object_types')->nullOnDelete();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->foreignId('resolved_rule_id')->nullable()->constrained('jurisdiction_rules')->nullOnDelete();
            $table->boolean('used_ai')->default(false);
            $table->text('ai_reasoning')->nullable();
            $table->string('feedback')->nullable(); // null|correct|wrong
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lookups');
    }
};
