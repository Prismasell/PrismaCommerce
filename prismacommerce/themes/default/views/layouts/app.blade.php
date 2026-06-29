{{-- Default theme base layout (foundation placeholder). Storefront rendering is
     wired up in a later milestone; this demonstrates theme structure only. --}}
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
</head>
<body>
    @yield('content')
</body>
</html>
