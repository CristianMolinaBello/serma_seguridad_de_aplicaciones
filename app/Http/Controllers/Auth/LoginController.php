<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{

    public function create(){
        return view('auth.login');
    }

    public function store(Request $request){

        $credentials= $request->validate([
            'email'=> ['required', 'email'],
            'password'=> ['required', 'string'],
        ]);

        $credentials ['email']= strtolower($credentials['email']) ;

        if (!auth()->attempt($credentials)){
            throw ValidationException::withMessages(['email'=>'Credenciales inválidas']);
        }

        $request->session()->regenerate();
        return redirect()->route('dashboard.dashboard');

    }

    public function destroy(Request $request){
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }


}