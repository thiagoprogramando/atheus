@use('App\Support\Money')
@php
    $role       = $budget->pivot->role;
    $canEdit    = in_array($role, ['owner', 'editor'], true);
    $isOwner    = $role === 'owner';
    $base       = Money::n($budget->base_amount);
    $running    = $base;    
    $allocated  = '0.00';
    $spentTotal = '0.00';

    foreach ($budget->items as $it) {
        $allocated  = Money::add($allocated, $it->base_amount);
        $spentTotal = Money::add($spentTotal, $it->spent ?? 0);
    }

    $baseLeft   = Money::sub($base, $allocated);
    $leftSum    = Money::sub($allocated, $spentTotal);
    $balance    = Money::sub($base, $spentTotal);
    $pct        = bccomp($base, '0', 2) > 0 ? min(100, (int) round(((float) $spentTotal / (float) $base) * 100)) : 0;
    $over       = bccomp($spentTotal, $base, 2) > 0;
    $visible    = 6;
@endphp

<article class="bcard" data-card data-id="{{ $budget->public_id }}">

    <header class="bcard-head">
        <h2 class="bcard-title">{{ $budget->name }}</h2>
        <span class="bcard-base">R$ {{ Money::brl($budget->base_amount) }}</span>

        <div class="bcard-actions only-open">
            @if ($canEdit)
                <button type="button" class="ico-btn" title="Adicionar item" data-modal="item" data-action="{{ route('items.store', $budget) }}" data-method="POST" data-title="Novo item">
                    <svg class="ico"><use href="#i-plus"/></svg>
                </button>
            @endif

            @if ($isOwner)
                <form method="POST" action="{{ route('budgets.archive', $budget) }}">
                    @csrf
                    <button type="submit" class="ico-btn" title="Arquivar orçamento">
                        <svg class="ico"><use href="#i-archive"/></svg>
                    </button>

                    <button type="button" class="ico-btn" title="Editar orçamento" data-modal="budget" data-action="{{ route('budgets.update', $budget) }}" data-method="PATCH" data-title="Editar orçamento" data-fill="{{ json_encode([ 'name' => $budget->name, 'description' => $budget->description, 'base_amount' => Money::brl($budget->base_amount)]) }}">
                        <svg class="ico"><use href="#i-edit"/></svg>
                    </button>

                    <button type="button" class="ico-btn is-del" title="Excluir orçamento" data-modal="delete" data-action="{{ route('budgets.destroy', $budget) }}" data-method="DELETE" data-title="Excluir orçamento" data-message="Excluir “{{ $budget->name }}” com todos os itens e lançamentos?">
                        <svg class="ico"><use href="#i-trash"/></svg>
                    </button>
                </form>
            @endif

            <a class="ico-btn" href="{{ route('budgets.report', $budget) }}" title="Relatório">
                <svg class="ico"><use href="#i-chart"/></svg>
            </a>

            @if ($canEdit)
                <button type="button" class="ico-btn" title="Copiar orçamento" data-modal="budget" data-action="{{ route('budgets.copy', $budget) }}" data-method="POST" data-title="Copiar orçamento" data-fill="{{ json_encode(['name' => mb_substr('Cópia de ' . $budget->name, 0, 255), 'description' => $budget->description, 'base_amount' => Money::brl($budget->base_amount)]) }}">
                    <svg class="ico"><use href="#i-copy"/></svg>
                </button>
            @endif

            <button type="button" class="ico-btn" data-close title="Fechar">
                <svg class="ico"><use href="#i-x"/></svg>
            </button>
        </div>
    </header>

    @if ($budget->description)
        <p class="bcard-desc only-open">{{ $budget->description }}</p>
    @endif

    <div class="bcard-sum">
        <span>Gasto <strong>R$ {{ Money::brl($spentTotal) }}</strong></span>
        <span>Saldo <strong class="{{ Money::tone($balance) }}">R$ {{ Money::brl($balance) }}</strong></span>
    </div>
    <div class="bar {{ $over ? 'is-over' : '' }}"><i style="width: {{ $pct }}%"></i></div>

    <div class="table-wrap">
        <table class="btable">
            <thead>
                <tr>
                    <th>ITEM</th>
                    <th class="num">ORÇADO</th>
                    <th class="num col-more">SALDO</th>
                    <th class="num col-more">GASTO</th>
                    <th class="num">SALDO</th>
                    <th class="col-act only-open">AÇÕES</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($budget->items as $item)
                    @php
                        $running = Money::sub($running, $item->base_amount);
                        $spent   = Money::n($item->spent ?? 0);
                        $left    = Money::sub($item->base_amount, $spent);
                    @endphp

                    <tr class="row-item {{ $loop->index >= $visible ? 'only-open' : '' }}">
                        <td class="name">
                            {{ $item->name }}
                            <span class="count only-open">{{ $item->entries->count() }} lanç.</span>
                        </td>
                        <td class="num">{{ Money::brl($item->base_amount) }}</td>
                        <td class="num col-more {{ Money::tone($running) }}">{{ Money::brl($running) }}</td>
                        <td class="num col-more">{{ Money::brl($spent) }}</td>
                        <td class="num {{ Money::tone($left) }}"><strong>{{ Money::brl($left) }}</strong></td>
                        <td class="col-act only-open">
                            @if ($canEdit)
                                <button type="button" class="ico-btn is-add" title="Adicionar lançamento" data-modal="entry" data-budget="{{ $budget->public_id }}" data-action="{{ route('entries.store', $item) }}" data-method="POST" data-title="Novo lançamento em {{ $item->name }}">
                                    <svg class="ico"><use href="#i-plus"/></svg>
                                </button>
                                <button type="button" class="ico-btn" title="Editar item" data-modal="item" data-action="{{ route('items.update', $item) }}" data-method="PATCH" data-title="Editar item" data-fill="{{ json_encode(['name' => $item->name, 'base_amount' => Money::brl($item->base_amount)]) }}">
                                    <svg class="ico"><use href="#i-edit"/></svg>
                                </button>
                                <button type="button" class="ico-btn is-del" title="Excluir item" data-modal="delete" data-action="{{ route('items.destroy', $item) }}" data-method="DELETE" data-title="Excluir item" data-message="Excluir “{{ $item->name }}” e seus lançamentos?">
                                    <svg class="ico"><use href="#i-trash"/></svg>
                                </button>
                            @endif
                        </td>
                    </tr>

                    @foreach ($item->entries as $entry)
                        <tr class="row-entry only-open">
                            <td class="name">
                                {{ $entry->description }}
                                <span class="e-meta">
                                    · {{ $entry->wallet->name ?? 'N/a Carteira' }} · {{ $entry->occurred_on->format('d/m/Y') }} · {{ $entry->user?->name ?? '—' }}
                                </span>
                                @if ($entry->category)
                                    <span class="chip" title="{{ $entry->category->subtitle }}"
                                        style="color: {{ $entry->category->color }};">
                                        · {{ $entry->category->name }}
                                    </span>
                                @endif
                            </td>
                            <td></td>
                            <td class="col-more"></td>
                            <td class="num col-more">{{ Money::brl($entry->amount) }}</td>
                            <td></td>
                            <td class="col-act">
                                @if ($canEdit)
                                    <button type="button" class="ico-btn" title="Editar lançamento" data-modal="entry" data-budget="{{ $budget->public_id }}" data-action="{{ route('entries.update', $entry) }}" data-method="PATCH" data-title="Editar lançamento" data-fill="{{ json_encode(['description' => $entry->description, 'amount' => Money::brl($entry->amount), 'occurred_on' => $entry->occurred_on->format('Y-m-d'), 'notes' => $entry->notes, 'wallet_id' => $entry->wallet_id, 'category_id' => $entry->category_id]) }}">
                                        <svg class="ico"><use href="#i-edit"/></svg>
                                    </button>
                                    <button type="button" class="ico-btn is-del" title="Excluir lançamento" data-modal="delete" data-action="{{ route('entries.destroy', $entry) }}" data-method="DELETE" data-title="Excluir lançamento" data-message="Excluir o lançamento “{{ $entry->description }}”?">
                                        <svg class="ico"><use href="#i-trash"/></svg>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr class="only-closed">
                        <td colspan="3" class="empty">Nenhum item ainda.</td>
                    </tr>
                    <tr class="only-open">
                        <td colspan="6" class="empty">
                            Nenhum item ainda. @if ($canEdit) Use o + do topo para adicionar. @endif
                        </td>
                    </tr>
                @endforelse

                @if ($budget->items->count() > $visible)
                    <tr class="row-more only-closed">
                        <td colspan="3">+ {{ $budget->items->count() - $visible }} {{ $budget->items->count() - $visible === 1 ? 'item' : 'itens' }}</td>
                    </tr>
                @endif
            </tbody>

            <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="num">{{ Money::brl($allocated) }}</td>
                    <td class="num col-more {{ Money::tone($baseLeft) }}">{{ Money::brl($baseLeft) }}</td>
                    <td class="num col-more">{{ Money::brl($spentTotal) }}</td>
                    <td class="num {{ Money::tone($leftSum) }}">{{ Money::brl($leftSum) }}</td>
                    <td class="col-act only-open"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</article>