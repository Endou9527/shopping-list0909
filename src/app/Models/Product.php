<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'price'
    ];

    public function shoppingLists()
    {
        return $this->belongsToMany(ShoppingList::class,'shopping_list_product');
    }

    public function scopeProductSearch($query,$product_id)
    {
        if(!empty($product_id)){
            $query->where('product_id',$product_id);
        }
    }

    public function scopeKeywordSearch($query,$keyword)
    {
        if(!empty($keyword))
            {
                $query->where('content','like','%'.$keyword . '%');
            }
    }
}
