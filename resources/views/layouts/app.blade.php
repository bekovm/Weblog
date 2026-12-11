<!DOCTYPE html>
<html>
<head>
    <title>Weblog - @yield('title')</title>
    <style>
    nav > a{
        color:blue;
    }    
    </style>
    @yield('styles')
</head>
<body>
    @include('partials.nav')
    @yield('content')
    @section('styles')
    <style>
        form {
            max-width:420px;
            margin:3rem auto;
            padding:1.5rem;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 16px #00000014;
        }
        fieldset {
            border: 1px solid #ccc;
            border-radius: 8px;
            
        }
        legend {
            padding: 0 0.5rem;
            font-weight: bold;
        }

    </style>
    @endsection
</body>
</html>