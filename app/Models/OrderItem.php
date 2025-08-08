<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'selected_flavors',
        'selected_addons',
        'selected_complements',
        'selected_drinks',
        'selected_halves',
        'observations',
        'quantity',
        'price',
    ];

    protected $casts = [
        'selected_flavors' => 'array',
        'selected_addons' => 'array',
        'selected_complements' => 'array',
        'selected_drinks' => 'array',
        'selected_halves' => 'array',
        'price' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
