<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegisterController extends Controller {

    public function index () {

        if (Auth::check()) {
            return redirect()->route('app');
        }

        return view('Auth.register');
    }
    
    public function store (Request $request) {

        $document = preg_replace('/\D/', '', $request->input('document'));
        $request->merge(['document' => $document]);

        $request->validate([
            'name'      => 'required|string|max:255',
            'document'  => 'required|string|max:20|unique:users,document',
            'email'     => 'required|string|email|max:255|unique:users,email',
            'password'  => ['required', 'regex:/^[\x21-\x40\x5B-\x60\x7B-\x7E]{6}$/'],
        ], [
            'name.required'      => 'O nome é obrigatório!',
            'name.max'           => 'O nome não pode ter mais que 255 caracteres!',
            'document.required'  => 'O CPF/CNPJ é obrigatório!',
            'document.max'       => 'O CPF/CNPJ não pode ter mais que 20 caracteres!',
            'document.unique'    => 'Este CPF/CNPJ já está cadastrado!',
            'email.required'     => 'O e-mail é obrigatório!',
            'email.email'        => 'Informe um e-mail válido!',
            'email.max'          => 'O e-mail não pode ter mais que 255 caracteres!',
            'email.unique'       => 'Este e-mail já está cadastrado!',
            'password.required'  => 'A senha é obrigatória!',
            'password.regex'     => 'A senha deve ter 6 caracteres, apenas números e símbolos (sem letras).',
        ]);

        $user               = new User();
        $user->uuid         = Str::uuid();
        $user->parent_id    = $request->indicator;
        $user->name         = $request->name;
        $user->document     = preg_replace('/\D/', '', $request->document);
        $user->email        = $request->email;
        $user->password     = bcrypt($request->password);
        if ($user->save()) {
            if (Auth::attempt(['email' => $user->email, 'password' => $request->password])) {
                return redirect()->route('app');
            }

            return redirect()->route('login')->with('success', 'Bem-vindo(a)! Faça Login para acessar o sistema!');
        }

        return redirect()->back()->with('error', 'Erro ao cadastrar-se, verifique os dados e tente novamente!');
    }
}
