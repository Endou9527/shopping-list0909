@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="page-title">
  <h2 class="page-title__logo">商品登録</h2>
</div>

<div class="page-contents">
  <form class="registerP" action="/new_product/store" method="get">
    <div class="name">
      <div class="name-item">
        <div class="name-item__label">
          <label for="name">商品名</label>
        </div>
        <div class="name-item__input">
          <input type="text" name="name" id="name">
        </div>
      </div>
      <div class="name-balidation"></div>
    </div>
    <div class="image">
      <div class="image-item">
        <div class="image-item__label">
          <label for="image">画像</label>
        </div>
        <div class="image-item__input">
          <input type="file" name="image" id="image">
        </div>
      </div>
      <div class="image-balidation"></div>
    </div>
    <div class="price">
      <div class="price-item">
        <div class="price-item__label">
          <label for="price">価格</label>
        </div>
        <div class="price-item__input">
          <input type="integer" name="price">円
        </div>
      </div>
      <div class="price-balidation"></div>
    </div>
    <div class="store">
      <button class="store-button">登録</button>
    </div>
  </form>
</div>
  
@endsection