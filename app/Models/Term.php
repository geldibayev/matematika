<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    use HasFactory;

    protected $fillable = [
        'term_qq', 'term_en', 'term_ru', 'katex', 'img', 'category_id', 'user_id'
    ];

    public function category() {
        return $this->belongsTo(TermCategory::class)->select('id', 'category_name');
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}
