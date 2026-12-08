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

        <table>
            <tr>
               <th>Titles</th>
               <th>Content</th>
               <th>Action</th>
            </tr>
            @foreach($articles as $article)
            <tr>
                <td>{{ $article->title }}</td>
                <td>{{ $article->content }}</td>
                <td>{{ $article->created_at }}</td>
                <td>
                    <a href="{{  route('articles.edit', $article->id) }}">Edit</a>
                </td>
            </tr>
            @endforeach
        </table>
        @endsection
    </body>
</html>