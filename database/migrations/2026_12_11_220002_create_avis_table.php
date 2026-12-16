<?php

use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avis', function (Blueprint $table) {
            $table->foreignIdFor(Oeuvre::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(User::class)->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            // Note de 0 à 5, comme la note des œuvres
            $table->float('rating');
            // created_at sert de date de publication
            $table->timestamps();
            // Une personne ne laisse qu'un avis par œuvre
            $table->primary(['oeuvre_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};
