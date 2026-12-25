<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Term extends Model
{
    use HasFactory;

    /** Karakalpak alphabet in the order used by the printed dictionaries. */
    private const ALPHABET = [
        'A', 'Á', 'B', 'D', 'E', 'F', 'G', 'Ǵ', 'H', 'X', 'I', 'Í', 'J', 'K', 'Q', 'L', 'M', 'N', 'Ń', 'O', 'Ó',
        'P', 'R', 'S', 'T', 'U', 'Ú', 'V', 'W', 'Y', 'Z', 'C', 'SH', 'CH',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'term_qq', 'term_en', 'term_ru', 'katex', 'img', 'category_id', 'user_id', 'book_id',
    ];

    /**
     * Key that sorts terms alphabetically in Karakalpak, which no database collation supports.
     */
    public function sortKey(): string
    {
        $words = preg_replace('/[^\p{L}]+/u', ' ', mb_strtoupper(str_replace('ı', 'Í', $this->term_qq)));

        return strtr($words, array_combine(self::ALPHABET, array_map(chr(...), range(65, 64 + count(self::ALPHABET)))));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TermCategory::class)->select('id', 'category_name');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(TikzImage::class);
    }
}
