<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShoppingListController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ShoppingListController::class,'index']);

// （新規登録）商品選択表示
Route::get('/register',[ShoppingListController::class,'register']);

// （新規登録）商品検索
Route::get('/register/search',[ShoppingListController::class,'search']);

// （新規登録）登録実行
Route::get('/register/store',[ShoppingListController::class,'store']);

// （詳細画面）商品選択表示
Route::get('/detail/{shopping_id}',[ShoppingListController::class,'detail']);

// （詳細画面）商品検索
Route::get('/detail/{shopping_id}/search',[ShoppingListController::class,'filter']);

// （詳細画面）更新実行
Route::patch('/detail/{shopping_id}/update',[ShoppingListController::class,'update']);

// （詳細画面）削除実行
Route::delete('/detail/{shopping_id}/delete',[ShoppingListController::class,'destroy']);

// （商品登録）登録画面表示
Route::get('/new_product',[ProductController::class,'registerP']);

// （商品登録）実行
Route::get('/new_product/store',[ProductController::class,'storeP']);