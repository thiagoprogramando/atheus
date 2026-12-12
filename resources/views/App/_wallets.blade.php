@use('App\Support\Money')

<dialog id="dlg-wallets" class="dlg is-wide">
    <div class="dlg-form">
        <h3>Carteiras</h3>

        @forelse ($wallets as $wallet)
            <div class="wl-row">
                <div class="wl-info">
                    <strong>{{ $wallet->name }}</strong>
                    <span class="wl-sub">
                        LANÇAMENTOS {{$wallet->entries->count() }}
                    </span>
                </div>

                <span class="wl-balance {{ Money::tone($wallet->spent ?? 0) }}">
                    R$ {{ Money::brl($wallet->spent ?? 0) }}
                </span>

                <div class="wl-actions">
                    <button type="button" class="ico-btn" title="Editar carteira" data-modal="wallet" data-action="{{ route('wallets.update', $wallet->id) }}" data-method="PATCH" data-title="Editar carteira" data-fill="{{ json_encode(['name' => $wallet->name, 'opening_balance' => Money::brl($wallet->opening_balance)]) }}">
                        <svg class="ico"><use href="#i-edit"/></svg>
                    </button>
                    <button type="button" class="ico-btn is-del" title="Excluir carteira" data-modal="delete" data-action="{{ route('wallets.destroy', $wallet->id) }}" data-method="DELETE" data-title="Excluir carteira" data-message="Excluir a carteira “{{ $wallet->name }}”? Os lançamentos continuam, mas deixam de contar no saldo dela.">
                        <svg class="ico"><use href="#i-trash"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <p class="dlg-msg">Você ainda não tem carteiras.</p>
        @endforelse

        <div class="dlg-actions">
            <button type="button" class="btn-app is-outline" data-dismiss>Fechar</button>
            <button type="button" class="btn-app" data-modal="wallet"  data-action="{{ route('wallets.store') }}" data-method="POST" data-title="Nova carteira">
                <svg class="ico"><use href="#i-plus"/></svg> Nova carteira
            </button>
        </div>
    </div>
</dialog>

<dialog id="dlg-wallet" class="dlg">
    <form method="POST" class="dlg-form">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <h3 data-title>Carteira</h3>

        <div class="field">
            <label for="w-name">Nome</label>
            <input id="w-name" name="name" maxlength="100" placeholder="Ex.: Conta Nubank, Dinheiro" required>
        </div>
        <div class="field">
            <label for="w-balance">Saldo inicial (R$)</label>
            <input id="w-balance" name="opening_balance" inputmode="decimal" oninput="maskValue(this)" placeholder="0,00">
        </div>

        <div class="dlg-actions">
            <button type="button" class="btn-app is-outline" data-dismiss>Cancelar</button>
            <button type="submit" class="btn-app">Salvar</button>
        </div>
    </form>
</dialog>