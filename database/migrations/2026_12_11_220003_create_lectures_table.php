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
        Schema::create('lectures', function (Blueprint $table) {
            $table->foreignIdFor(Oeuvre::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(User::class)->constrained()->onDelete('cascade');
            $table->enum('status', ['en_cours', 'termine', 'a_voir'])->default('a_voir');
            $table->text('personal_note')->nullable();
            $table->timestamps();
            // Une seule lecture par personne et par œuvre
            $table->primary(['oeuvre_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lectures');
    }
};
