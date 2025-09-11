<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // （商品登録）登録画面 
    public function registerP(){
        return view('register');
    }
    
    // （商品登録）実行
    public function storeP(Request $request)
    {
        $products = $request->all();
        Product::create($products);
        
        return redirect('/');
    }
}
