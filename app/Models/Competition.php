<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['description', 'place_id', 'time'])]
class Competition extends Model
{
    /** @use HasFactory<\Database\Factories\CompetitionFactory> */
    use HasFactory;

    function placeBelongsTo()
    {
        return $this->belongsTo(Place::class);
    }

    function resultHasMany()
    {
        return $this->hasMany(Result::class);
    }
}
