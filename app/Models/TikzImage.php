<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TikzImage extends Model
{
    use HasFactory;

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }
}
