<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>@yield('title', config('app.name', 'Atheus'))</title>

        <link rel="stylesheet" href="{{ asset('css/atheus.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        <script src="{{ asset('js/mask.js') }}"></script>
        <script src="{{ asset('js/app.js') }}"></script>
    </head>
    <body class="app">
        
        <svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0" aria-hidden="true">
            <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
            <symbol id="i-edit" viewBox="0 0 24 24"><path d="M17 3a2.83 2.83 0 0 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></symbol>
            <symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m5 5v6m4-6v6"/></symbol>
            <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
            <symbol id="i-wallet" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="15" rx="3"/><path d="M22 11h-5a2 2 0 0 0 0 4h5"/><circle cx="17.5" cy="13" r=".5"/></symbol>
        </svg>

        <header class="topbar">
            <a class="brand" href="{{ route('budgets.index') }}">{{ config('app.name', 'Atheus') }}</a>

            <button type="button" class="btn-app" data-modal="budget" data-action="{{ route('budgets.store') }}" data-method="POST" data-title="Novo orçamento">
                <svg class="ico"><use href="#i-plus"/></svg> Novo orçamento
            </button>

            <button type="button" class="btn-app is-ghost" data-modal="wallets">Carteiras</button>
            <button type="button" class="btn-app is-ghost" data-modal="categories">Categorias</button>

            <div class="who">
                <span class="avatar-sm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="who-name">{{ auth()->user()->name }}</span>
            </div>

            <form method="GET" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-app is-ghost">Sair</button>
            </form>
        </header>

        <main class="wrap">
            @yield('content')
        </main>

        <div class="backdrop"></div>
    </body>
</html>