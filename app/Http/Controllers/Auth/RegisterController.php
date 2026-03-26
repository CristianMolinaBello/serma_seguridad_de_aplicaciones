<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class RegisterController extends Controller
{

    public function create(){
            return view('auth.register');
    }

    public function store(Request $request){

        $validated = $request->validate([
            'name' =>['required', 'string', 'max:80'],
            'email' =>['required', 'email', 'unique:users'],
            'password' =>['required', 'min:8', 'confirmed'],

        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
        ]);

        auth()->login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard.dashboard');

    }
}