<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BudgetController extends Controller {

    public function index(Request $request)
    {
        $budgets = $request->user()->budgets()
            ->whereNull('budgets.archived_at')
            ->with([
                'categories', // categorias do dono do orçamento: alimentam o seletor do lançamento
                'items' => fn ($q) => $q->withSum('entries as spent', 'amount'),
                'items.entries' => fn ($q) => $q->with([
                    'user:id,name',
                    'wallet:id,name,deleted_at',
                    'category:id,name,subtitle,color', // o label que aparece na linha do lançamento
                ]),
            ])
            ->orderByDesc('budgets.updated_at')
            ->get();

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

        return back()->with('success', 'Orçamento criado!');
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
}