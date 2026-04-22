<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    @livewireStyles
    <title>@yield('titulo')</title>
</head>
<body>
    <main>
        @yield('content')
    </main>
    
    @livewireScripts
    <script src="{{ asset('bootstrap/css/bootstrap.bundle.min.js') }}"></script>
</body>
</html>