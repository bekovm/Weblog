<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@section('title', 'Edit Article')</title>
    @extends('layouts.app')
</head>
<body>
   @section('content') <form action="{{ route('articles.update', $article->id) }}" method="POST">
   @csrf
   @method('PUT')
   <label for="title">Article Title</label>
   <input type="text" name="title" value="{{ $article->title }}">
    <br>
    <label for="content" center>Content</label>
   <textarea cols="30" rows="10" name="content">{{ $article->content}}</textarea>
    <br>
    <button type="submit">Update button</button>
    </form>
    @endsection
</body>
</html>