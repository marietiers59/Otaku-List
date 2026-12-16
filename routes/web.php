<?php

use App\Http\Controllers\AvisController;
use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'accueil')->name('accueil');
Route::view('/presentation', 'presentation')->name('presentation');

Route::view('/contact', 'contact')->name('contact');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::resource('oeuvres', OeuvreController::class)->except(['index', 'show']);
    // Épisodes : créés depuis une œuvre, puis modifiés ou supprimés directement (question 1.2 du jalon 4)
    Route::resource('oeuvres.episodes', EpisodeController::class)->except('index')->shallow();
    // Comptes : réservés à l'administrateur (la gate manage-users laisse passer l'administrateur grâce à Gate::before)
    Route::resource('utilisateurs', UtilisateurController::class)->except('show')->middleware('can:manage-users');
    // Lectures : chacun gère les siennes depuis son profil (question 3.1 du jalon 5)
    Route::post('/lectures', [LectureController::class, 'store'])->name('lectures.store');
    Route::put('/lectures/{oeuvre}/{user}', [LectureController::class, 'update'])->name('lectures.update');
    Route::delete('/lectures/{oeuvre}/{user}', [LectureController::class, 'destroy'])->name('lectures.destroy');
    // Avis : déposés depuis la fiche d'une œuvre, modifiés ou supprimés par leur auteur (question 4.1 du jalon 5)
    Route::post('/oeuvres/{oeuvre}/avis', [AvisController::class, 'store'])->name('avis.store');
    Route::put('/avis/{oeuvre}/{user}', [AvisController::class, 'update'])->name('avis.update');
    Route::delete('/avis/{oeuvre}/{user}', [AvisController::class, 'destroy'])->name('avis.destroy');
});

// Liste et fiche des œuvres : publiques (remarque de l'oral du 10/12). Déclarées après le groupe auth, sinon /oeuvres/create serait pris pour une fiche
Route::resource('oeuvres', OeuvreController::class)->only(['index', 'show']);
