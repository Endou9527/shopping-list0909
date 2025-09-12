<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'ショッピングリスト')</title>
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  @yield('css')
</head>

<body>
  <header class="header">
    <div class="header-left">
      <a href="/" class="header-left__logo">ShoppingList</a>
    </div>
  </header>
  <main>
    @yield('content')
  </main>
</body>

</html>