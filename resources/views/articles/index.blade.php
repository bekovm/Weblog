<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@section('Weblog', 'Index page')</title>
        @extends('layouts.app')
  </head>
    <body>
        @section('content')
        <h1>Weblog Articles</h1>

        <table border="1">
            <tr>
               <th>Articles</th>
               <th>Content</th>
               <th>Action</th>
               <th>Category</th>
            </tr>
            @foreach($articles as $article)
            <tr>
                <td>{{ $article->title }}</td>
                <td>{{ $article->content }}</td>
                <td>{{ $article->created_at }}</td>
                <td> {{ $article->category->title }} </td>
                <td>
                    <a href="{{  route('articles.edit', $article->id) }}">Edit/Delete</a>
                </td>
            </tr>
            @endforeach
        </table>
        @endsection
    </body>
</html>