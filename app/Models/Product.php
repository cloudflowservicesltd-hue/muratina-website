<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'size', 'price', 'currency',
        'tagline', 'description', 'abv', 'badge', 'stock',
        'image', 'is_featured', 'sort',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function imageUrl(): string
    {
        if (!$this->image) {
            return 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=800&q=80&auto=format&fit=crop';
        }
        // External URL (http…) or local storage path
        return str_starts_with($this->image, 'http')
            ? $this->image
            : Storage::url($this->image);
    }

    public function whatsappLink(string $rawNumber): string
    {
        $digits = preg_replace('/[^0-9]/', '', $rawNumber);
        $msg    = "Hi, I'd like to order: {$this->name} ({$this->size}) — {$this->currency} " . number_format((float) $this->price);
        return "https://wa.me/{$digits}?text=" . urlencode($msg);
    }

    public function scopeFeatured($q)
    {
        return $q->where('is_featured', true);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('sort')->orderBy('id');
    }
}
