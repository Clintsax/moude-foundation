<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = ['name', 'title', 'bio', 'photo', 'order', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function photoUrl(): string
    {
        return $this->photo ? asset('storage/' . $this->photo) : asset('images/logo-bold.png');
    }
}
