<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_acts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // stable seeder key, e.g. "zakon-o-komunalnim-delatnostima"
            $table->string('name');
            $table->string('type'); // zakon|uredba|odluka|statut|pravilnik|osnivacki_akt
            $table->string('gazette_ref')->nullable(); // e.g. "Sl. glasnik RS 88/2011, 104/2016, 95/2018, 94/2024"
            $table->string('url')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_acts');
    }
};
