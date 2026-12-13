<?php

namespace App\Http\Controllers;

use App\Models\BudgetItem;
use App\Models\Entry;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Support\Arr;

class EntryController extends Controller {

    public function store(Request $request, BudgetItem $item) {

        // Gate::authorize('edit', $item->budget);

        $data       = $this->validated($request, $item->budget->owner_id);
        $walletId = Arr::pull($data, 'wallet_id');
        $categoryId = Arr::pull($data, 'category_id');

        $entry            = $item->entries()->make($data);
        $entry->user_id   = $request->user()->id;
        $entry->wallet_id = $walletId;
        $entry->category_id = $categoryId;
        $entry->save();

        return back()->with('ok', 'Lançamento adicionado.');
    }

    public function update(Request $request, Entry $entry) {

        // Gate::authorize('edit', $entry->item->budget);

        $data       = $this->validated($request, $entry->item->budget->owner_id);
        $walletId = Arr::pull($data, 'wallet_id');
        $categoryId = Arr::pull($data, 'category_id');
        $entry->fill($data);
        $entry->category_id = $categoryId;

        if ((int) $entry->user_id === (int) $request->user()->id) {
            $entry->wallet_id = $walletId;
        }

        $entry->save();
        return back()->with('ok', 'Lançamento atualizado.');
    }

    public function destroy(Entry $entry) {

        // Gate::authorize('edit', $entry->item->budget);
        $entry->delete();
        return back()->with('ok', 'Lançamento excluído.');
    }

    private function validated(Request $request, int $budgetOwnerId): array
    {
        $request->merge(['amount' => Money::parse($request->input('amount'))]);

        return $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'amount'      => ['required', 'numeric', 'not_in:0', 'between:-999999999999.99,999999999999.99'],
            'occurred_on' => ['required', 'date'],
            'notes'       => ['nullable', 'string', 'max:2000'],
            // só aceita carteira ativa do próprio usuário que está lançando
            'wallet_id'   => [
                'nullable',
                Rule::exists('wallets', 'id')
                    ->where('user_id', $request->user()->id)
                    ->whereNull('deleted_at'),
            ],
            // só aceita categoria do dono do orçamento (quem compartilhou)
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', $budgetOwnerId),
            ],
        ], [
            'wallet_id.exists'   => 'Carteira inválida.',
            'category_id.exists' => 'Categoria inválida para este orçamento.',
        ]);
    }
}