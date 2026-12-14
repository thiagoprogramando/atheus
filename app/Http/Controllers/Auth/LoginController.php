<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {
    
    public function index () {

        if (Auth::check()) {
            return redirect()->route('app');
        }

        return view('Auth.login');
    }

    public function logon (Request $request) {

        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => ['required', 'regex:/^[\x21-\x40\x5B-\x60\x7B-\x7E]{6}$/'],
        ], [
            'email.exists'   => 'Você ainda não possui cadastro! <a href="'.route('register').'">Cadastre-se aqui</a> para ter sua Conta.',
            'password.regex' => 'A senha deve ter 6 caracteres, apenas números e símbolos (sem letras).',
        ]);

        $credentials = $request->only(['email', 'password']);
        if (Auth::attempt($credentials)) {
            return redirect()->route('app');
        } else {
            return redirect()->back()->withInput($request->only('email'))->with('error', 'Credenciais inválidas!');
        }
    }

    public function logout () {

        Auth::logout();
        return redirect()->route('login');
    }
}
