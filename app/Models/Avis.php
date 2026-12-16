<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Avis extends Pivot
{
    use HasFactory;

    // Un modèle pivot cherche sa table au singulier : on la nomme nous-mêmes
    protected $table = 'avis';

    protected $fillable = ['oeuvre_id', 'user_id', 'title', 'content', 'rating'];

    protected $casts = ['rating' => 'float'];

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
