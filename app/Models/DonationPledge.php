<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationPledge extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'amount', 'category', 'message', 'status'];

    protected $casts = ['amount' => 'decimal:2'];

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'confirmed' => 'Confirmed'];
}
