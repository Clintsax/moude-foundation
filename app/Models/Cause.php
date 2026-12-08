<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Cause extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'description', 'image',
        'goal_amount', 'raised_amount', 'category', 'featured', 'active', 'sort_order',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'active' => 'boolean',
        'goal_amount' => 'decimal:2',
        'raised_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (Cause $cause) {
            if (blank($cause->slug)) {
                $cause->slug = static::uniqueSlug($cause->title, $cause->id);
            }
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function percent(): int
    {
        if ($this->goal_amount <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->raised_amount / $this->goal_amount) * 100));
    }

    public function imageUrl(): string
    {
        if (! $this->image) {
            return asset('images/gallery/photo-15.jpg');
        }

        return str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : asset('storage/' . $this->image);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('sort_order');
    }
}
