<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\BudgetItem;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BudgetItemController extends Controller {
    
    public function store(Request $request, Budget $budget) {
        // Gate::authorize('edit', $budget);

        $budget->items()->create($this->validated($request));

        return back()->with('success', 'Item adicionado.');
    }

    public function update(Request $request, BudgetItem $item) {

        // Gate::authorize('edit', $item->budget);

        $item->update($this->validated($request));

        return back()->with('success', 'Item atualizado.');
    }

    public function destroy(BudgetItem $item) {

        // Gate::authorize('edit', $item->budget);

        $item->delete();

        return back()->with('success', 'Item excluído.');
    }

    private function validated(Request $request): array {

        $request->merge(['base_amount' => Money::parse($request->input('base_amount'))]);
        return $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'base_amount' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);
    }
}