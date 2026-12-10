<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryPhoto extends Model
{
    protected $fillable = ['image', 'category', 'caption', 'sort_order', 'active'];

    protected $casts = ['active' => 'boolean'];

    public const CATEGORIES = [
        'feeding' => 'Feeding Program',
        'education' => 'Education Support',
        'outreach' => 'Community Outreach',
        'welfare' => 'Welfare & Empowerment',
    ];

    public function imageUrl(): string
    {
        return str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : asset('storage/' . $this->image);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('sort_order');
    }
}
