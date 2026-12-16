<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Genre extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    /** Les œuvres de ce genre : $genre->oeuvres */
    public function oeuvres(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class);
    }
}
