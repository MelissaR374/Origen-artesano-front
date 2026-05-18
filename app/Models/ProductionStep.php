<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionStep extends Model
{
    protected $fillable = [
        'product_id',
        'step_order',
        'step_name',
        'description',
        'evidence_url',
        'step_date',
    ];

    protected function casts(): array
    {
        return [
            'step_order' => 'integer',
            'step_date' => 'date',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}