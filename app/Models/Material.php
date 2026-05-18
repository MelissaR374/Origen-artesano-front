<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'name',
        'description',
        'origin',
        'sustainable_status',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_materials')
            ->withPivot('quantity_description', 'notes')
            ->withTimestamps();
    }
}
