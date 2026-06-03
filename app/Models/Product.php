<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'description',
        'price', 'stock', 'is_active',
    ];

    // Cast tipe data secara otomatis
    protected $casts = [
        'price'     => 'decimal:2',
        'is_active' => 'boolean',
        'stock'     => 'integer',
    ];

    /**
     * Product ini milik satu Category. (belongsTo)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Product memiliki banyak Tag melalui tabel pivot product_tag. (Many to Many)
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Item-item order yang merujuk ke product ini.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
