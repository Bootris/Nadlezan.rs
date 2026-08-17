<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('object_types', function (Blueprint $table) {
            $table->id();
            $table->string('name_sr');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->string('category'); // mobilijar|infrastruktura|zelenilo|saobracaj|otpad|rasveta|voda
            $table->json('keywords')->nullable(); // AI classification hints
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('object_types');
    }
};
