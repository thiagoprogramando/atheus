@extends('Layouts.guest')

@section('content')
    <h1>Bem-vindo(a)!</h1>
    <p class="subtitle">Seus orçamentos de maneira prática!</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('created-register') }}">
        @csrf
        <div class="field">
            <label for="email">Qual seu nome:</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
            @error('name') <span class="erro">{{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label for="document">Qual seu CPF/CNPJ:</label>
            <input id="document" class="document" type="text" name="document" value="{{ old('document') }}" oninput="maskCpfCnpj(this)" required>
            @error('document') <span class="erro">{{ $message }}</span> @enderror
        </div>
        <div class="field">
            <label for="email">Qual seu melhor e-mail:</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <span class="erro">{{ $message }}</span> @enderror
        </div>
        <x-pin-field name="password" label="Escolha uma senha:" :hint="false"/>

        <div class="row-between">
            <label class="check">
                <input type="checkbox" name="remember" value="1" checked> Concordo com os Termos de Uso e Política de Privacidade
            </label>
        </div>

        <button type="submit" class="btn">CADASTRAR-ME</button>
    </form>

    
    <p class="auth-links">
        Já tem conta? <a href="{{ route('login') }}">Entre aqui</a>
    </p>
@endsection
