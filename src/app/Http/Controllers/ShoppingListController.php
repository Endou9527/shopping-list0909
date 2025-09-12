<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ShoppingList;

class ShoppingListController extends Controller
{
    // 初期画面表示
    public function index(){
        $shopping_list = ShoppingList::all();
        return view('index', compact('shopping_list'));
    }
    // （新規登録）商品選択表示
    public function register()
    {
        $products = Product::all();
        return view('create',compact('products'));
    }
    // （新規登録）商品検索
    public function search(Request $request)
    {
        $keyword = $request->input('keyword__input'); // フォームのnameと一致

        // 商品名で部分一致検索
        $products = Product::query()
            ->when($keyword, function ($query, $keyword) {
                return $query->where('name', 'LIKE', "%{$keyword}%");
            })
            ->get();

        return view('create', compact('products', 'keyword'));
    }
    // （新規登録）登録実行
    public function store(Request $request){
        $request->validate([
            'products' => 'required|array',
        ]);
        // shopping_lists テーブルに 1件新規作成
        $shoppingList = ShoppingList::create();

        // 中間テーブル (shopping_list_product) に商品を紐付け
        $shoppingList->products()->attach($request->products);

        return redirect()->back()->with('success', '商品を登録しました');
    }
    // （詳細画面）商品選択表示
    public function detail($shopping_id){
        // 対象の shopping_list と紐づく product_id を取得
        $shoppingList = ShoppingList::with('products')->findOrFail($shopping_id);
        // products テーブルの全商品
        $products = Product::all();

        return view('select', compact('shoppingList', 'products'));
    }
    // （詳細画面）商品検索
    public function filter(Request $request,$shopping_id){
        $shoppingList = ShoppingList::with('products')->findOrFail($shopping_id);

        $keyword = $request->input('keyword__input');
        $filter  = $request->input('filter'); // all or checked

        // 基本は商品全件
        $query = Product::query();

        // 商品名キーワード検索
        if (!empty($keyword)) {
            $query->where('name', 'LIKE', "%{$keyword}%");
        }

        // フィルタ処理
        if ($filter === 'checked') {
            // 選択済みの商品だけ
            $query->whereIn('id', $shoppingList->products->pluck('id'));
        }
        // all の場合は特に制限なし

        $products = $query->get();

        return view('select', compact('shoppingList', 'products', 'keyword', 'filter'));
    }
    // （詳細画面）更新実行
    public function update(Request $request, $shopping_id)
    {
        $shoppingList = ShoppingList::findOrFail($shopping_id);

        $request->validate([
            'products' => 'required|array',
        ]);

        // 中間テーブルに選択商品を同期（追加・削除を自動で反映）
        $shoppingList->products()->sync($request->products);

        return redirect()->back()->with('success', '商品リストを更新しました');
    }
    // （詳細画面）削除実行
    public function destroy($shopping_id)
    {
        $shoppingList = ShoppingList::findOrFail($shopping_id);

        // 中間テーブルも自動で削除されるようにしたい場合は
        // products() リレーションに cascade delete を設定しておくと安心
        $shoppingList->products()->detach(); // 中間テーブルから関連を解除
        $shoppingList->delete();

        return redirect('/')->with('success', 'ショッピングリストを削除しました');
    }
}
