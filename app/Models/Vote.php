<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Option;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = ['option_id', 'user_id'];

    public function option(): BelongsTo
    {
        return $this->belongsTo(Option::class);
    }
}
