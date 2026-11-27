<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['point', 'competition_id', 'user_id'])]
class Result extends Model
{
    /** @use HasFactory<\Database\Factories\ResultFactory> */
    use HasFactory;

    function userBelongsTo()
    {
        return $this->belongsTo(User::class);
    }

    function competitionBelongsTo()
    {
        return $this->belongsTo(Competition::class);
    }
}
