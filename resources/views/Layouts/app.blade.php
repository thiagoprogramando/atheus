<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0D0D04">
    <title>@yield('title', config('app.name', 'Atheus'))</title>
    <link rel="stylesheet" href="{{ asset('css/atheus.css') }}?v={{ filemtime(public_path('css/atheus.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="app">
    {{-- Ícones (sprite). Uso: <svg class="ico"><use href="#i-plus"/></svg> --}}
    <svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0" aria-hidden="true">
        <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
        <symbol id="i-edit" viewBox="0 0 24 24"><path d="M17 3a2.83 2.83 0 0 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></symbol>
        <symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m5 5v6m4-6v6"/></symbol>
        <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
        <symbol id="i-menu" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></symbol>
        <symbol id="i-chevron" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
        <symbol id="i-wallet" viewBox="0 0 24 24">
            <rect x="2" y="5" width="20" height="15" rx="3"/>
            <path d="M22 11h-5a2 2 0 0 0 0 4h5"/>
            <circle cx="17.5" cy="13" r=".5"/>
        </symbol>
        <symbol id="i-tag" viewBox="0 0 24 24">
            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
            <path d="M7 7h.01"/>
        </symbol>
    </svg>

    {{-- Links do menu da conta. Cada um só vira link quando a rota existir; antes disso aparece "em breve". --}}
    @php
        $accountLinks = [
            'Perfil'        => 'profile.edit',
            'Configurações' => 'settings.index',
            'Assinaturas'   => 'subscriptions.index',
        ];
    @endphp

    <header class="topbar">
        <a class="brand" href="{{ route('budgets.index') }}">{{ config('app.name', 'Atheus') }}</a>

        {{-- Só aparece no celular/tablet: abre e fecha o menu --}}
        <button type="button" class="menu-toggle" data-menu-toggle
                aria-controls="topnav" aria-expanded="false" aria-label="Abrir menu">
            <svg class="ico ico-menu"><use href="#i-menu"/></svg>
            <svg class="ico ico-close"><use href="#i-x"/></svg>
        </button>

        {{-- Mesmo conteúdo nas duas telas: na larga fica em linha, na estreita vira painel --}}
        <nav class="topnav" id="topnav" aria-label="Menu principal">
            <button type="button" class="btn-app"
                    data-modal="budget"
                    data-action="{{ route('budgets.store') }}"
                    data-method="POST"
                    data-title="Novo orçamento">
                <svg class="ico"><use href="#i-plus"/></svg> Novo orçamento
            </button>

            <button type="button" class="btn-app is-ghost" data-modal="wallets">
                <svg class="ico"><use href="#i-wallet"/></svg> Carteiras
            </button>

            <button type="button" class="btn-app is-ghost" data-modal="categories">
                <svg class="ico"><use href="#i-tag"/></svg> Categorias
            </button>

            {{-- Menu da conta: avatar + nome. No desktop é um dropdown; no celular a lista fica aberta no painel --}}
            <div class="usermenu" data-usermenu>
                <button type="button" class="usermenu-btn" data-usermenu-toggle
                        aria-expanded="false" aria-controls="usermenu-list">
                    <span class="avatar-sm">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="who-name">{{ auth()->user()->name }}</span>
                    <svg class="ico ico-chevron"><use href="#i-chevron"/></svg>
                </button>

                <div class="usermenu-list" id="usermenu-list">
                    @foreach ($accountLinks as $label => $routeName)
                        @if (Route::has($routeName))
                            <a href="{{ route($routeName) }}">{{ $label }}</a>
                        @else
                            <span class="is-soon" aria-disabled="true">{{ $label }} <small>em breve</small></span>
                        @endif
                    @endforeach

                    <hr>

                    <form method="GET" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="is-danger">Sair</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <main class="wrap">
        @yield('content')
    </main>

    <div class="backdrop"></div>

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
</body>
</html>