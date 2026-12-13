<dialog id="dlg-categories" class="dlg is-wide">
    <div class="dlg-form">
        <h3>Categorias</h3>

        @forelse ($categories as $category)
            <div class="wl-row">
                <div class="wl-info">
                    <strong>{{ $category->name }}</strong>
                    <span class="wl-sub">
                        {{$category->subtitle ?? ' '}}
                    </span>
                </div>

                <div class="wl-actions">
                    <button type="button" class="ico-btn" title="Editar categoria" data-modal="category" data-action="{{ route('categories.update', $category->id) }}" data-method="PATCH" data-title="Editar categoria" data-fill="{{ json_encode(['name' => $category->name, 'subtitle' => $category->subtitle, 'color' => $category->color]) }}">
                        <svg class="ico"><use href="#i-edit"/></svg>
                    </button>
                    <button type="button" class="ico-btn is-del" title="Excluir categoria" data-modal="delete" data-action="{{ route('categories.destroy', $category->id) }}" data-method="DELETE" data-title="Excluir categoria" data-message="Excluir a categoria “{{ $category->name }}”? Ela some de todos os seus orçamentos, inclusive os compartilhados, e os lançamentos ficam sem categoria.">
                        <svg class="ico"><use href="#i-trash"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <p class="dlg-msg">Você ainda não tem categorias.</p>
        @endforelse

        <div class="dlg-actions">
            <button type="button" class="btn-app is-outline" data-dismiss>Fechar</button>
            <button type="button" class="btn-app" data-modal="category" data-action="{{ route('categories.store') }}" data-method="POST" data-title="Nova categoria">
                <svg class="ico"><use href="#i-plus"/></svg> Nova categoria
            </button>
        </div>
    </div>
</dialog>

<dialog id="dlg-category" class="dlg">
    <form method="POST" class="dlg-form">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <h3 data-title>Categoria</h3>

        <div class="field">
            <label for="c-name">Título</label>
            <input id="c-name" name="name" maxlength="60" placeholder="Ex.: Material" required>
        </div>
        <div class="field">
            <label for="c-sub">Subtítulo</label>
            <input id="c-sub" name="subtitle" maxlength="120" placeholder="Ex.: Cimento, areia, tijolo">
        </div>
        <div class="field">
            <label for="c-color">Cor</label>
            <input id="c-color" type="color" name="color" value="#144C44" required>
        </div>

        <div class="dlg-actions">
            <button type="button" class="btn-app is-outline" data-dismiss>Cancelar</button>
            <button type="submit" class="btn-app">Salvar</button>
        </div>
    </form>
</dialog>