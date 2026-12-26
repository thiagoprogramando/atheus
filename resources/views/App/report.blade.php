@use('App\Support\Money')
@extends('Layouts.app')

@section('title', 'Relatório · ' . $budget->name)

@section('content')
    @php $leftSum = Money::sub($allocated, $spentTotal); @endphp

    <div class="page-head">
        <h1>Relatório · {{ $budget->name }}</h1>
        <a class="back-link" href="{{ route('budgets.index') }}">← Voltar aos orçamentos</a>
    </div>

    <section class="rep-grid">
        <div class="rep-card">
            <h2>Por categoria</h2>
            @include('App._bars', ['data' => $byCategory])
        </div>
        <div class="rep-card">
            <h2>Por carteira</h2>
            @include('App._bars', ['data' => $byWallet])
        </div>
    </section>

    <section class="kpis">
        <div class="kpi">
            <span class="kpi-label">Prejuízo</span>
            <strong class="{{ bccomp($loss, '0', 2) > 0 ? 'is-neg' : '' }}">R$ {{ Money::brl($loss) }}</strong>
            <small>Soma dos valores estourados nos itens</small>
        </div>

        <div class="kpi">
            <span class="kpi-label">Itens estourados</span>
            <strong class="{{ $overCount > 0 ? 'is-neg' : '' }}">{{ $overCount }}</strong>
            <small>de {{ $items->count() }} {{ $items->count() === 1 ? 'item' : 'itens' }}</small>
        </div>

        <div class="kpi">
            <span class="kpi-label">Total lançado</span>
            <strong>R$ {{ Money::brl($spentTotal) }}</strong>
            <small>Soma de todos os lançamentos</small>
        </div>

        <div class="kpi">
            <span class="kpi-label">Saldo</span>
            <strong class="{{ Money::tone($balance) }}">R$ {{ Money::brl($balance) }}</strong>
            <small>Orçado R$ {{ Money::brl($base) }} − gasto</small>
        </div>
    </section>

    <section class="rep-card">
        <h2>Itens</h2>
        <div class="table-wrap">
            <table class="btable">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="num">Orçado</th>
                        <th class="num">Gasto</th>
                        <th class="num">Saldo</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="row-item">
                            <td class="name">
                                {{ $item->name }}
                                <span class="count">{{ $item->count }} lanç.</span>
                            </td>
                            <td class="num">{{ Money::brl($item->base) }}</td>
                            <td class="num">{{ Money::brl($item->spent) }}</td>
                            <td class="num {{ Money::tone($item->left) }}"><strong>{{ Money::brl($item->left) }}</strong></td>
                            <td class="num">
                                @if ($item->over)
                                    <span class="tag-over" title="Estourou R$ {{ Money::brl($item->overBy) }}">Estourado</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Este orçamento ainda não tem itens.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="num">{{ Money::brl($allocated) }}</td>
                        <td class="num">{{ Money::brl($spentTotal) }}</td>
                        <td class="num {{ Money::tone($leftSum) }}">{{ Money::brl($leftSum) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section class="rep-card">
        <h2>Lançamentos</h2>
        <div class="table-wrap">
            <table class="btable">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Item</th>
                        <th>Categoria</th>
                        <th>Carteira</th>
                        <th class="num">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $entry)
                        <tr class="row-item">
                            <td class="nowrap">{{ $entry->occurred_on->format('d/m/Y') }}</td>
                            <td class="name">
                                {{ $entry->description }}
                                <span class="rep-sub">{{ $entry->user?->name ?? '—' }}</span>
                            </td>
                            <td>{{ $entry->item->name }}</td>
                            <td>
                                @if ($entry->category)
                                    <span class="chip" style="margin-left: 0; background: {{ $entry->category->color }}; color: {{ $entry->category->text_color }}">
                                        {{ $entry->category->name }}
                                    </span>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                            <td>{{ $entry->wallet?->name ?? '—' }}</td>
                            <td class="num">{{ Money::brl($entry->amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Ainda não há lançamentos neste orçamento.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rep-card">
        <h2>Feedback</h2>
        <textarea class="fb-box" rows="5" readonly placeholder="Em breve, uma análise deste orçamento gerada por IA aparecerá aqui."></textarea>
    </section>

    @include('App._modals')
    @include('App._wallets')
    @include('App._categories')
@endsection