<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'product_id', 'quantity', 'price'];

    protected $casts = [
        'price'    => 'decimal:2',
        'quantity' => 'integer',
    ];

    /**
     * OrderItem ini milik satu Order. (belongsTo)
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * OrderItem ini merujuk ke satu Product. (belongsTo)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
