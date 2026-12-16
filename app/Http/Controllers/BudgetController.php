<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BudgetController extends Controller {

    public function index(Request $request) {

        $budgets = $request->user()->budgets()
            ->whereNull('budgets.archived_at')
            ->with(['categories', 'items' => fn ($q) => $q->withSum('entries as spent', 'amount'), 'items.entries' => fn ($q) => $q->with(['user:id,name', 'wallet:id,name,deleted_at', 'category:id,name,subtitle,color'])])
            ->orderByDesc('budgets.updated_at')->get();

        $wallets    = $request->user()->wallets()->withSpent()->orderBy('name')->get();
        $categories = $request->user()->categories;

        return view('App.index', compact('budgets', 'wallets', 'categories'));
    }

    public function store(Request $request) {

        $data = $this->validated($request);
        DB::transaction(function () use ($request, $data) {
            $budget = $request->user()->ownedBudgets()->create($data);
            $budget->users()->attach($request->user()->id, ['role' => 'owner']);
        });

        return redirect()->route('budgets.index')->with('ok', 'Orçamento criado.');
    }

    public function update(Request $request, Budget $budget) {
        // Gate::authorize('manage', $budget);
        $budget->update($this->validated($request));
        return back()->with('success', 'Orçamento atualizado.');
    }

    public function destroy(Budget $budget) {
        // Gate::authorize('manage', $budget);
        $budget->delete();
        return back()->with('success', 'Orçamento excluído.');
    }

    private function validated(Request $request): array {

        $request->merge(['base_amount' => Money::parse($request->input('base_amount'))]);
        return $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'base_amount' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);
    }

    public function archived(Request $request) {

        $budgets    = $request->user()->budgets()->whereNotNull('budgets.archived_at')->orderByDesc('budgets.archived_at')->get();
        $wallets    = $request->user()->wallets()->withSpent()->orderBy('name')->get();
        $categories = $request->user()->categories;

        return view('App.archived', compact('budgets', 'wallets', 'categories'));
    }

    public function copy(Request $request, Budget $budget) {
        // Gate::authorize('edit', $budget);

        $data = $this->validated($request);

        DB::transaction(function () use ($request, $budget, $data) {
            $copy = $request->user()->ownedBudgets()->create($data + [
                'currency'  => $budget->currency,
                'starts_on' => $budget->starts_on,
                'ends_on'   => $budget->ends_on,
            ]);
            $copy->users()->attach($request->user()->id, ['role' => 'owner']);

            foreach ($budget->items as $item) {
                $copy->items()->create([
                    'name'        => $item->name,
                    'base_amount' => $item->base_amount,
                    'position'    => $item->position,
                ]);
            }
        });

        return redirect()->route('budgets.index')->with('ok', 'Orçamento copiado com os itens e valores, sem lançamentos.');
    }

    public function archive(Budget $budget) {
        // Gate::authorize('manage', $budget);

        $budget->forceFill(['archived_at' => now()])->save();
        return redirect()->route('budgets.index')->with('ok', 'Orçamento arquivado. Você o encontra em Arquivados, no menu da conta.');
    }

    public function unarchive(Budget $budget) {
        // Gate::authorize('manage', $budget);

        $budget->forceFill(['archived_at' => null])->save();
        return redirect()->route('budgets.index')->with('ok', 'Orçamento restaurado na tela principal.');
    }
}