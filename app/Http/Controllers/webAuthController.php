<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class webAuthController extends Controller
{
    //
    public function register(Request $request)
    {
        $validated= $request->validate([
            'name'=>'required|string|max:255',
            'email'=> 'required|email|unique:users',
            'password'=> 'required|min:8|max|32|confirmed',
        ]);
        $user= User::create($validated);
        Auth::login($user);
    }
    public function login(Request $request)
    {
        $credentials = $request->validate(
            ['email'=>'required|email', 'password'=> 'required',]
        );
         if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/')->with('status', 'Logged in!');
        }
        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
