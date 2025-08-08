<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'name',
        'additional_price',
        'active',
        'is_premium',
    ];

    protected $casts = [
        'additional_price' => 'decimal:2',
        'active' => 'boolean',
        'is_premium' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
