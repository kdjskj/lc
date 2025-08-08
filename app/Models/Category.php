<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'allow_flavors',
        'allow_addons',
        'allow_complements',
        'allow_drinks',
        'allow_observations',
    ];

    protected $casts = [
        'status' => 'boolean',
        'allow_flavors' => 'boolean',
        'allow_addons' => 'boolean',
        'allow_complements' => 'boolean',
        'allow_drinks' => 'boolean',
        'allow_observations' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
