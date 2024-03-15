<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class TikzImage extends Model
{
    use HasFactory;
    protected $fillable = [
        'url',
        'term_id',
    ];
    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    protected static function booted()
    {
        self::deleted(function (TikzImage $image) {
            Storage::disk('public')->delete($image->url);
        });
    }
}
