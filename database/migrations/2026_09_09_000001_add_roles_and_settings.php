<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Više naloga u admin panelu: `users.role` deli admine (svi delovi panela)
 * od urednika (samo punjenje baze), plus `settings` — key/value tabela za
 * tekst sajta koji se menja iz panela, bez deploy-a.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('editor')->after('password');
        });

        // Do sada je svaki nalog bio pun admin — zadrži im taj nivo pristupa.
        DB::table('users')->update(['role' => 'admin']);

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
