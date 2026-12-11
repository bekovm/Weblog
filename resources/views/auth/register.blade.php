@section('title', 'Register')
@extends('layouts.app')
@section('content')
<h1>Register</h1>
<form action="/register" method="POST">
    @csrf
    <label for="name">Name</label>
    <input name="name" placeholder="Full Name" required /> 
</form>

@endsection