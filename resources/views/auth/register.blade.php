@section('title', 'Register')
@extends('layouts.app')
@section('content')
<h1>Register</h1>
<form action="/register" method="POST">
    @csrf
    <fieldset>
        <legend>Create your account</legend>
    <label for="name">Name</label>
    <input name="name" placeholder="Your Full Name" required /> 

    <label for="email">Email address</label>
    <input type="email" name="email" placeholder="Your Email" required />

    <label>Password</label>
    <input type="password" name="password" placeholder="Password" required />

    <button>Register</button>
    </fieldset>
</form>

@endsection