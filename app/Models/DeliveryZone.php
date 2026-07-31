<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryZone extends Model
{
    protected $fillable = ['code', 'name', 'fee', 'free_at', 'sort'];

    public function areas(): HasMany
    {
        return $this->hasMany(DeliveryArea::class)->orderBy('sort')->orderBy('name');
    }

    public function scopeOrdered($q)
    {
        return $q->orderBy('sort')->orderBy('id');
    }
}
