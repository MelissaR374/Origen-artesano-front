<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'product_id',
        'certificate_code',
        'certificate_hash',
        'blockchain_network',
        'contract_address',
        'token_id',
        'transaction_hash',
        'certificate_url',
        'status',
        'verified_by',
        'minted_at',
    ];

    protected function casts(): array
    {
        return [
            'minted_at' => 'datetime',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}