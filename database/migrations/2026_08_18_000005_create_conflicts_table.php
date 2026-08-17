<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conflicts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('object_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('zone_id')->nullable()->constrained()->nullOnDelete();
            $table->json('institution_ids');
            $table->text('description');
            $table->string('status')->default('open'); // open|resolved
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conflicts');
    }
};
