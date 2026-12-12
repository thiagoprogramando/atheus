<?php

namespace App\Http\Controllers;

use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WalletController extends Controller {

    public function store(Request $request) {

        $request->user()->wallets()->create($this->validated($request));
        return back()->with('ok', 'Carteira criada.');
    }

    public function update(Request $request, string $wallet) {
        
        $wallet = $request->user()->wallets()->findOrFail($wallet);
        $wallet->update($this->validated($request, $wallet->id));

        return back()->with('ok', 'Carteira atualizada.');
    }

    public function destroy(Request $request, string $wallet) {

        $request->user()->wallets()->findOrFail($wallet)->delete();
        return back()->with('ok', 'Carteira excluída. Os lançamentos continuam com o histórico dela.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array {

        $request->merge([
            'opening_balance' => Money::parse($request->input('opening_balance')) ?? '0',
        ]);

        return $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('wallets', 'name')->where('user_id', $request->user()->id)->whereNull('deleted_at')->ignore($ignoreId),
            ],
            'opening_balance' => ['required', 'numeric', 'between:-999999999999.99,999999999999.99'],
        ], [
            'name.unique' => 'Você já tem uma carteira com esse nome.',
        ]);
    }
}