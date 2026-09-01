<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->string('director_name')->nullable();
            $table->string('director_title')->nullable(); // "direktor", "v.d. direktora", "načelnik uprave"…
            $table->string('contacts_source_url')->nullable(); // where the contact data was verified
            $table->date('contacts_checked_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->dropColumn(['director_name', 'director_title', 'contacts_source_url', 'contacts_checked_at']);
        });
    }
};
