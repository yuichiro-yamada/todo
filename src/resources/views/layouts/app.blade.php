<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo</title>
    <link rel= "stylesheet" href="{{asset('css/sanitize.css')}}" />
    <link rel= "stylesheet" href="{{asset('css/common.css')}}" />
    <link rel= "stylesheet" href="{{asset('css/index.css')}}" />
    @yield('css')

</head>
<body>
    <header class="header">
        <a class="header__logo" href="/">
            Todo
        </a>
        <a class="header__submenu" href="/categories">
            カテゴリ一覧
        </a>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>