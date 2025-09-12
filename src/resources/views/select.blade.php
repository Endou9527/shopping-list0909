@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/select.css') }}">
@endsection

@section('content')
  <div class="page-title">
    <h2 class="page-title__logo">商品選択</h2>
  </div>

  <div class="page-contents">
    <div class="content-left">
      <h3 class="left__title-section">絞り込む</h3>
      <div class="left__search-section">
        <div class="search__title" >商品名</div>
        <form class="search__form__keyword" action="{{ url('/detail/' . $shoppingList->id . '/search') }}" method="GET">
          <input type="text" name="keyword__input" value="{{ $keyword ?? '' }}">

          <div class="left__filter-section">
            <div class="filter__title">絞りこみ</div>
            {{-- 「すべて」 --}}
            <div class="all">
              <input type="checkbox" id="all" name="filter" value="all" {{ ($filter ?? 'all')=== 'all' ? 'checked' : '' }}>
              <label for="all">すべて</label>
            </div>
            {{-- チェック済 --}}
            <div class="checked">
              <input type="checkbox" id="checked" name="filter" value="checked" {{ ($filter ?? '') === 'checked' ? 'checked' : '' }}>
              <label for="checked">選択中</label>
            </div>
          </div>
          <button class="keyword__submit">検索</button>
        </form>
      </div>
    </div>
    <div class="content-right">
      <div class="right__new-product">
        <a href="/new_product">＋商品を追加</a>
      </div>

      <form action="/detail/{{ $shoppingList->id }}/update" method="POST">
        @csrf
        @method('PATCH')
        <div class="right__product">
          @foreach($products as $product)
          <div class="products">
            <input type="checkbox" name="products[]" value="{{ $product->id }}" id="product_{{ $product->id }}"{{ $shoppingList->products->contains($product->id) ? 'checked' : '' }}>
            <label class="product__image" for="product_{{ $product->id }}">
              <img src="{{ asset('storage/' .$product->image) }}" alt="{{ $product->name }}の画像">
            </label>  
            <label class="product__content" for="product_{{ $product->id }}">
              <div class="name">{{ $product->name }}</div>
              <div class="price">{{ $product->price }}</div>
            </label>  
          </div>
          @endforeach
        </div>
        <button type="submit">更新</button>
        <a href="/" class="right__back-button">戻る</a>
      </form>
    </div>
  </div>
@endsection