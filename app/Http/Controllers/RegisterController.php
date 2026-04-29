<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RegisterController
{
    public function create()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'Age'   => 'required|integer|min:1|max:120',
        ]);

        User::create([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'age'   => $validated['Age'],
        ]);

        return redirect()->back()->with('success', 'Account created successfully!');
    }
}