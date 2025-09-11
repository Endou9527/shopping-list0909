<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoppingList extends Model
{
    use HasFactory;

    protected $guarded = [];

    // 商品との多対多リレーション
    public function products()
    {
        return $this->belongsToMany(Product::class, 'shopping_list_product', 'shopping_list_id', 'product_id');
    }
}
