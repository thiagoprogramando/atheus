@extends('Layouts.guest')

@section('content')
    <h1>Entrar</h1>
    <p class="subtitle">Seus orçamentos de maneira prática!</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('logon') }}">
        @csrf

        <div class="field">
            <label for="email">E-MAIL</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <x-pin-field name="password" label="SENHA" :hint="false"/>

        <div class="row-between">
            <label class="check">
                <input type="checkbox" name="remember" value="1"> Lembrar de mim 
            </label>

            <a href="{{ route('forgout') }}">Esqueci a senha</a>
        </div>

        <button type="submit" class="btn">Entrar</button>
    </form>

    
    <p class="auth-links">
        Não tem conta? <a href="{{ route('register') }}">Cadastre-se</a>
    </p>
@endsection
