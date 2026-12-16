<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Episode extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'episode_number', 'release_date', 'oeuvre_id', 'user_id'];

    protected function casts(): array
    {
        return ['release_date' => 'date'];
    }

    /** L'œuvre dont l'épisode fait partie : $episode->oeuvre */
    public function oeuvre(): BelongsTo
    {
        return $this->belongsTo(Oeuvre::class);
    }

    /** Le compte qui a créé l'épisode (null si le compte a été supprimé) : $episode->user */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
