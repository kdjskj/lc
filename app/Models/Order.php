<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_address',
        'customer_address_reference',
        'customer_whatsapp',
        'payment_method',
        'change_due',
        'total_price',
        'status',
        'deliverer_id',
        'neighborhood_id',
        'delivery_fee',
    ];

    protected $casts = [
        'change_due' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Pendente',
            'accepted' => 'Aceito',
            'out_for_delivery' => 'Saiu para Entrega',
            'delivered' => 'Entregue',
            'canceled' => 'Cancelado',
            default => 'Desconhecido',
        };
    }

    public function deliverer()
    {
        return $this->belongsTo(Deliverer::class);
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }
}