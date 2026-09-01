<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurisdiction_rule_legal_act', function (Blueprint $table) {
            $table->id(); // real PK: the same act can back one rule through several članovi
            $table->foreignId('jurisdiction_rule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('legal_act_id')->constrained()->cascadeOnDelete();
            $table->string('article')->nullable(); // "čl. 2 st. 1 tač. 5"; null = the act as a whole
            $table->text('excerpt')->nullable(); // verbatim quote of the provision
            $table->text('note')->nullable(); // why this norm is relevant to this rule
            $table->timestamps();

            $table->index(['jurisdiction_rule_id', 'legal_act_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurisdiction_rule_legal_act');
    }
};
