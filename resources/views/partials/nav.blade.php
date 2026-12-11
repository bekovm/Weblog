<!DOCTYPE html>
<html lang="en">
<head>
    <title>App Name - @yield('title')</title>
</head>
<body>
    <nav>
        <a href="{{ route('articles.index') }}">Articles</a>
        <a href="{{ route('articles.create') }}">Create Articles</a>
        <a href="/register">Register</a>
    </nav>
</body>
</html>