<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Poll;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Vote;

class Option extends Model
{
    use HasFactory;

    protected $fillable = ['option', 'poll_id'];

    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}
