<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Street-level jurisdiction: a rule can target one street, which beats
        // zone rules, which beat city-wide rules.
        Schema::create('streets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('normalized_name')->unique(); // diacritics-free lowercase match key
            $table->json('aliases')->nullable(); // alternative spellings / old names
            $table->foreignId('zone_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::table('jurisdiction_rules', function (Blueprint $table) {
            $table->foreignId('street_id')->nullable()->after('zone_id')->constrained()->nullOnDelete();
            // Counterpart to legal_basis: what documented practice showed
            // ("praksa je pokazala..."), curated through the admin panel.
            $table->text('practice_basis')->nullable()->after('legal_basis');
        });

        // Citizen-submitted experience: the chain of institutions they were
        // bounced between, with evidence. Moderated in Filament; only approved
        // reports are shown publicly and counted as "nadležnost iz prakse".
        Schema::create('practice_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('object_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lookup_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('zone_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('street_id')->nullable()->constrained()->nullOnDelete();
            // Who in the end accepted/solved it — set or confirmed by the moderator.
            $table->foreignId('institution_id')->nullable()->constrained()->nullOnDelete();
            $table->string('address')->nullable();
            $table->text('description');
            $table->json('steps')->nullable(); // [{institution_name, outcome, note}]
            $table->json('evidence_paths')->nullable(); // private-disk files
            $table->string('reporter_name')->nullable(); // never shown publicly
            $table->string('reporter_contact')->nullable(); // never shown publicly
            $table->string('status')->default('pending'); // pending|approved|rejected
            $table->text('moderation_note')->nullable();
            $table->timestamps();

            $table->index(['object_type_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_reports');
        Schema::table('jurisdiction_rules', function (Blueprint $table) {
            $table->dropConstrainedForeignId('street_id');
            $table->dropColumn('practice_basis');
        });
        Schema::dropIfExists('streets');
    }
};
