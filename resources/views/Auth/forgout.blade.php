@extends('Layouts.guest')

@section('content')

    @if(empty($code))
        <h1>Recuperar Acesso</h1>
        <p class="subtitle">Enviaremos um link de redefinição para o seu e-mail.</p>

        <form method="POST" action="{{ route('send-reset-link') }}">
            @csrf
            <div class="field">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>

            <button type="submit" class="btn" style="margin-top: 1.5rem">Enviar link</button>
        </form>
    @else
        <h1>Escolha uma nova senha!</h1>
        <p class="subtitle">
            <small class="text-danger">A senha deve ter 6 dígitos, incluindo apenas números e símbolos.</small>
        </p>
        
        <form method="POST" action="{{ route('reset-password', ['code' => $code]) }}">
            @csrf
            <x-pin-field name="password" label="SENHA" :hint="false"/>
            @error('password') <span class="erro">{{ $message }}</span> @enderror
            <x-pin-field name="password_confirmation" label="CONFIRME A SENHA" :hint="false"/>
            @error('password_confirmation') <span class="erro">{{ $message }}</span> @enderror

            <button type="submit" class="btn" style="margin-top: 1.5rem">Redefinir senha</button>
        </form>
    @endif

    <p class="auth-links">
        <a href="{{ route('login') }}">Voltar para o login</a>
    </p>
@endsection
