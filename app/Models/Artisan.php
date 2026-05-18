<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artisan extends Model
{
    protected $fillable = [
        'user_id',
        'workshop_name',
        'community',
        'municipality',
        'state',
        'craft_type',
        'biography',
        'phone',
        'profile_photo',
        'verification_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}