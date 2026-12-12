@extends('Layouts.app')

@section('title', 'Orçamentos · ' . config('app.name', 'Atheus'))

@section('content')
    @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($budgets->isEmpty())
        <div class="empty-board">
            <h2>Nenhum orçamento ainda</h2>
            <p>Clique em “Novo orçamento” para criar o primeiro.</p>
        </div>
    @else
        <div class="board">
            @foreach ($budgets as $budget)
                <div class="bslot">
                    @include('App._card', ['budget' => $budget])
                </div>
            @endforeach
        </div>
    @endif

   @include('App._modals')
   @include('App._wallets')
@endsection