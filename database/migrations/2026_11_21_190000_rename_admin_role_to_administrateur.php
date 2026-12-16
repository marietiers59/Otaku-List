<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * L'énoncé du jalon 3 nomme le rôle « administrateur » : on renomme la valeur des comptes existants.
 * Les valeurs sont écrites en dur (et non User::ROLE_…) : une migration doit toujours produire le même résultat.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'admin')->update(['role' => 'administrateur']);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'administrateur')->update(['role' => 'admin']);
    }
};
