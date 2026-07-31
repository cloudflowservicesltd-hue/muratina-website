<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class BlogPost extends Model
{
    protected $fillable = [
        'author_id', 'title', 'slug', 'category', 'excerpt',
        'body', 'reading_time', 'image', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($q)
    {
        return $q->whereNotNull('published_at')
                 ->where('published_at', '<=', now());
    }

    public function imageUrl(): string
    {
        if (!$this->image) {
            return 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=1200&q=80&auto=format&fit=crop';
        }
        return str_starts_with($this->image, 'http')
            ? $this->image
            : Storage::url($this->image);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
