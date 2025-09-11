<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ShoppingList</title>
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  @yield('css')
</head>

<body>
  <header>
    <div class="header-left">
      <h1 class="header-left__logo">ShoppingList</h1>
    </div>
  </header>
  <main>
    @yield('content')
  </main>
</body>

</html>