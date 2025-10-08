<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> @yield('title')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/kazibu.png') }}" />
    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}" />
    <script src="{{ asset('admin/js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('admin/js/jquery.PrintArea.js') }}"></script>
</head>
<body>
    @yield('content')
    @yield('styles')
    @yield('scripts')
</body>
</html>