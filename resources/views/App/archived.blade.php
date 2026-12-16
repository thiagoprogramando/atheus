@use('App\Support\Money')
@extends('layouts.app')

@section('title', 'Arquivados · ' . config('app.name', 'Atheus'))

@section('content')
    <div class="page-head">
        <h1>Arquivados</h1>
        <a class="back-link" href="{{ route('budgets.index') }}">← Voltar aos orçamentos</a>
    </div>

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
            <h2>Nenhum orçamento arquivado</h2>
            <p>Os orçamentos que você arquivar aparecem aqui.</p>
        </div>
    @else
        <div class="arch-list">
            @foreach ($budgets as $budget)
                <div class="arch-row">
                    <div class="arch-info">
                        <strong>{{ $budget->name }}</strong>
                        <span class="arch-sub">
                            R$ {{ Money::brl($budget->base_amount) }}
                            · arquivado em {{ $budget->archived_at->format('d/m/Y') }}
                        </span>
                    </div>

                    @if ($budget->pivot->role === 'owner')
                        <div class="arch-actions">
                            <form method="POST" action="{{ route('budgets.unarchive', $budget) }}">
                                @csrf
                                <button type="submit" class="btn-app is-ghost">
                                    <svg class="ico"><use href="#i-restore"/></svg> Desarquivar
                                </button>
                            </form>

                            <button type="button" class="btn-app is-danger" data-modal="delete" data-action="{{ route('budgets.destroy', $budget) }}" data-method="DELETE" data-title="Excluir orçamento" data-message="Excluir “{{ $budget->name }}” com todos os itens e lançamentos?">
                                <svg class="ico"><use href="#i-trash"/></svg> Excluir
                            </button>
                        </div>
                    @else
                        <span class="arch-sub">Arquivado pelo dono</span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @include('App._modals')
    @include('App._wallets')
    @include('App._categories')
@endsection