<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'title', 'slug', 'event_date', 'location', 'excerpt',
        'description', 'image', 'status', 'active',
    ];

    protected $casts = [
        'event_date' => 'date',
        'active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Event $event) {
            if (blank($event->slug)) {
                $event->slug = static::uniqueSlug($event->title, $event->id);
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

    public function imageUrl(): string
    {
        if (! $this->image) {
            return asset('images/gallery/photo-19.jpg');
        }

        return str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : asset('storage/' . $this->image);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderByDesc('event_date');
    }
}
