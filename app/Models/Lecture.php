<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Lecture extends Pivot
{
    use HasFactory;

    /** Valeur en base => libellé affiché */
    public const STATUTS = [
        'en_cours' => 'En cours',
        'termine' => 'Terminé',
        'a_voir' => 'À voir',
    ];

    protected $table = 'lectures';

    protected $fillable = ['oeuvre_id', 'user_id', 'status', 'personal_note'];

    /** L'auteur : $avis->user ou $lecture->user */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** L'œuvre concernée : $avis->oeuvre ou $lecture->oeuvre */
    public function oeuvre(): BelongsTo
    {
        return $this->belongsTo(Oeuvre::class);
    }
}
