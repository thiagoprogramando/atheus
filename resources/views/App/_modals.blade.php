
<dialog id="dlg-budget" class="dlg">
    <form method="POST" class="dlg-form">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <h3 data-title>Orçamento</h3>

        <div class="field">
            <label for="b-name">Nome</label>
            <input id="b-name" name="name" maxlength="255" required>
        </div>
        <div class="field">
            <label for="b-desc">Descrição</label>
            <input id="b-desc" name="description" maxlength="1000">
        </div>
        <div class="field">
            <label for="b-base">Valor base (R$)</label>
            <input id="b-base" name="base_amount" inputmode="decimal" class="money" oninput="maskValue(this)" placeholder="0,00" required>
        </div>

        <div class="dlg-actions">
            <button type="button" class="btn-app is-outline" data-dismiss>Cancelar</button>
            <button type="submit" class="btn-app">Salvar</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-item" class="dlg">
    <form method="POST" class="dlg-form">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <h3 data-title>Item</h3>

        <div class="field">
            <label for="i-name">Nome</label>
            <input id="i-name" name="name" maxlength="255" required>
        </div>
        <div class="field">
            <label for="i-base">Valor orçado (R$)</label>
            <input id="i-base" name="base_amount" inputmode="decimal" class="money" oninput="maskValue(this)" placeholder="0,00" required>
        </div>

        <div class="dlg-actions">
            <button type="button" class="btn-app is-outline" data-dismiss>Cancelar</button>
            <button type="submit" class="btn-app">Salvar</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-entry" class="dlg">
    <form method="POST" class="dlg-form">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <h3 data-title>Lançamento</h3>

        <div class="field">
            <label for="e-desc">Descrição</label>
            <input id="e-desc" name="description" maxlength="255" required>
        </div>
        <div class="grid-2">
            <div class="field">
                <label for="e-date">Data</label>
                <input id="e-date" type="date" name="occurred_on" required>
            </div>
            <div class="field">
                <label for="e-amount">Valor (R$)</label>
                <input id="e-amount" name="amount" inputmode="decimal" class="money" oninput="maskValue(this)" placeholder="0,00" required>
            </div>
        </div>
        <div class="field">
            <label for="e-wallet">Carteira</label>
            <select id="e-wallet" name="wallet_id">
                <option value="">Nenhuma Carteira</option>
                @foreach ($wallets as $wallet)
                    <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="e-category">Nenhuma Categoria</label>
            <select id="e-category" name="category_id"></select>
        </div>
        <div class="field">
            <label for="e-notes">Observações</label>
            <input id="e-notes" name="notes" maxlength="2000">
        </div>

        <div class="dlg-actions">
            <button type="button" class="btn-app is-outline" data-dismiss>Cancelar</button>
            <button type="submit" class="btn-app">Salvar</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-delete" class="dlg">
    <form method="POST" class="dlg-form">
        @csrf
        <input type="hidden" name="_method" value="DELETE">
        <h3 data-title>Excluir</h3>
        <p class="dlg-msg" data-message></p>

        <div class="dlg-actions">
            <button type="button" class="btn-app is-outline" data-dismiss>Cancelar</button>
            <button type="submit" class="btn-app is-danger">Excluir</button>
        </div>
    </form>
</dialog>