<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['page_key', 'label', 'route_prefix', 'is_enabled', 'coming_soon_title', 'coming_soon_message'])]
class PageSetting extends Model
{
    protected $fillable = ['page_key', 'label', 'route_prefix', 'is_enabled', 'coming_soon_title', 'coming_soon_message'];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', true);
    }

    public function scopeDisabled($query)
    {
        return $query->where('is_enabled', false);
    }
}
