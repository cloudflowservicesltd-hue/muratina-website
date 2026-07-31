<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Testimonial extends Model
{
    protected $fillable = [
        'name', 'location', 'rating', 'quote',
        'video', 'poster', 'is_active', 'sort',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rating'    => 'integer',
        'sort'      => 'integer',
    ];

    /**
     * Resolve the playable video URL.
     * Accepts a storage path (storage/app/public/...) or external URL; also handles YouTube IDs.
     */
    public function videoUrl(): ?string
    {
        if (!$this->video) {
            return null;
        }
        $v = $this->video;

        // YouTube ID or URL → embed URL
        if (preg_match('/^[A-Za-z0-9_\-]{6,15}$/', $v) && !str_contains($v, '/')) {
            return "https://www.youtube.com/embed/{$v}?autoplay=1&mute=1&loop=1&playlist={$v}";
        }
        if (preg_match('#youtube\.com/watch\?v=([^&]+)#', $v, $m) || preg_match('#youtu\.be/([^?&]+)#', $v, $m)) {
            $id = $m[1];
            return "https://www.youtube.com/embed/{$id}?autoplay=1&mute=1&loop=1&playlist={$id}";
        }

        return str_starts_with($v, 'http') ? $v : Storage::url($v);
    }

    public function posterUrl(): ?string
    {
        if (!$this->poster) {
            return null;
        }
        return str_starts_with($this->poster, 'http')
            ? $this->poster
            : Storage::url($this->poster);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('sort')->orderBy('id');
    }
}
