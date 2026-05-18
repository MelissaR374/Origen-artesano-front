<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'artisan_id',
        'name',
        'description',
        'category',
        'technique',
        'estimated_time',
        'price',
        'stock',
        'status',
        'authenticity_status',
        'public_url',
        'qr_code_url',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    public function artisan()
    {
        return $this->belongsTo(Artisan::class);
    }

    public function materials()
    {
        return $this->belongsToMany(Material::class, 'product_materials')
            ->withPivot('quantity_description', 'notes')
            ->withTimestamps();
    }

    public function productionSteps()
    {
        return $this->hasMany(ProductionStep::class)->orderBy('step_order');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
