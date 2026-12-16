<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Un numéro d'épisode ne peut apparaître qu'une fois par œuvre (#36).
     * L'unicité porte sur le couple (oeuvre_id, episode_number) : chaque œuvre a son épisode 1.
     * Nouvelle migration plutôt que modification de celle qui crée la table : elle a déjà été jouée.
     */
    public function up(): void
    {
        Schema::table('episodes', function (Blueprint $table) {
            $table->unique(['oeuvre_id', 'episode_number']);
        });
    }

    public function down(): void
    {
        Schema::table('episodes', function (Blueprint $table) {
            $table->dropUnique(['oeuvre_id', 'episode_number']);
        });
    }
};
