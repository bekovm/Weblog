<!DOCTYPE html>
<html>
<head>
    <title>App Name - @yield('title')</title>
    <style>
    nav > a{
        color:blue;
    }    
    </style>
</head>
<body>
    @include('partials.nav')
    @yield('content')
</body>
</html>