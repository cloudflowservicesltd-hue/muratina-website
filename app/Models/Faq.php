<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['category', 'question', 'answer', 'sort'];

    public function scopeOrdered($q)
    {
        return $q->orderBy('category')->orderBy('sort')->orderBy('id');
    }

    public function scopeGrouped($q)
    {
        return $q->ordered()->get()->groupBy('category');
    }
}
