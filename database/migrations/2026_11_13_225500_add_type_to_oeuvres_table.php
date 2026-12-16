<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Ajoute le type de l'oeuvre (anime ou manga), oublie au jalon 1 */
    public function up(): void
    {
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->enum('type', ['anime', 'manga'])->default('anime');
        });
    }

    public function down(): void
    {
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
