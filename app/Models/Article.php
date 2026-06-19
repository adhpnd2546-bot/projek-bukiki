<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'konten',
        'gambar',
        'sumber',
        'penulis',
        'kategori',
        'status',
        'tanggal_terbit',
    ];

    protected $casts = [
        'tanggal_terbit' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Article $article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->judul);
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'publish');
    }
}
