<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'image', 'eyebrow', 'heading', 'heading_accent', 'subtext',
        'primary_label', 'primary_url', 'secondary_label', 'secondary_url',
        'sort_order', 'active',
    ];

    protected $casts = ['active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('sort_order');
    }

    public function imageUrl(): string
    {
        return str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : asset('storage/' . $this->image);
    }
}
