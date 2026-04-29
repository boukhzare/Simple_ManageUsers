<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController
{
    public function index()
    {
        $users = User::all();
        return view('admin', compact('users'));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin')->with('success', 'User deleted successfully!');
    }

    public function edit(User $user)
    {
        return view('edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'age'   => 'required|integer|min:1|max:120',
        ]);

        $user->update($validated);
        return redirect()->route('admin')->with('success', 'User updated successfully!');
    }
}