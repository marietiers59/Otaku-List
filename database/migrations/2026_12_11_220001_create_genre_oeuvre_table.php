<?php

use App\Models\Genre;
use App\Models\Oeuvre;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table pivot : une ligne = « ce genre va avec cette œuvre »
        Schema::create('genre_oeuvre', function (Blueprint $table) {
            $table->foreignIdFor(Genre::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Oeuvre::class)->constrained()->onDelete('cascade');
            // Clé primaire sur les deux colonnes : un couple n'existe qu'une fois
            $table->primary(['genre_id', 'oeuvre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('genre_oeuvre');
    }
};
