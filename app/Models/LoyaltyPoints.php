<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class LoyaltyPoints extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'points',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getProgressBarAttribute()
    {
        $maxPoints = 10;
        $progress = '';
        
        for ($i = 1; $i <= $maxPoints; $i++) {
            if ($i <= $this->points) {
                $progress .= '✅';
            } else {
                $progress .= '🚫';
            }
        }
        
        return $progress;
    }
}
