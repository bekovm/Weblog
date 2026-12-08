<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegisteredUserController extends Controller
{
    public function create() 
    {
        return view('auth.register');
    }

    public function store(Request $request) 
    {
        // Validate incoming request
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:user'], 
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        // Create the user in the database
        $users = User::create([
            'name' => ['required', ]
        ]);
        // Log them in
        // Redirect home
    }
}
