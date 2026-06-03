<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'total_price', 'status'];

    protected $casts = [
        'total_price' => 'decimal:2',
    ];

    /**
     * Order ini milik satu User. (belongsTo)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu Order memiliki banyak OrderItem. (One to Many)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
