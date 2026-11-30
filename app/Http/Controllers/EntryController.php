<?php

namespace App\Http\Controllers;

use App\Models\BudgetItem;
use App\Models\Entry;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EntryController extends Controller {

    public function store(Request $request, BudgetItem $item) {
        // Gate::authorize('edit', $item->budget);

        $entry          = $item->entries()->make($this->validated($request));
        $entry->user_id = $request->user()->id; // fora do fillable de propósito
        $entry->save();

        return back()->with('ok', 'Lançamento adicionado.');
    }

    public function update(Request $request, Entry $entry) {
        // Gate::authorize('edit', $entry->item->budget);

        $entry->update($this->validated($request));

        return back()->with('ok', 'Lançamento atualizado.');
    }

    public function destroy(Entry $entry) {
        // Gate::authorize('edit', $entry->item->budget);

        $entry->delete();

        return back()->with('ok', 'Lançamento excluído.');
    }

    private function validated(Request $request): array {

        $request->merge(['amount' => Money::parse($request->input('amount'))]);
        return $request->validate([
            'description' => ['required', 'string', 'max:255'],
            'amount'      => ['required', 'numeric', 'not_in:0', 'between:-999999999999.99,999999999999.99'],
            'occurred_on' => ['required', 'date'],
            'notes'       => ['nullable', 'string', 'max:2000'],
        ]);
    }
}