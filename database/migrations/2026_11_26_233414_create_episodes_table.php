<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('episodes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('episode_number');
            $table->date('release_date')->nullable();
            // L'œuvre de l'épisode : supprimer l'œuvre supprime ses épisodes.
            $table->foreignId('oeuvre_id')->constrained()->cascadeOnDelete();
            // Qui a créé l'épisode : nécessaire aux droits du #35.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('episodes');
    }
};
