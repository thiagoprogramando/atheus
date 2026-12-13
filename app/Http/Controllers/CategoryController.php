<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller {
    
    public function store(Request $request) {
        $request->user()->categories()->create($this->validated($request));
        return back()->with('ok', 'Categoria criada.');
    }

    public function update(Request $request, string $category) {
        $category = $request->user()->categories()->findOrFail($category);
        $category->update($this->validated($request, $category->id));
        return back()->with('ok', 'Categoria atualizada.');
    }

    public function destroy(Request $request, string $category) {
        $request->user()->categories()->findOrFail($category)->delete();
        return back()->with('ok', 'Categoria excluída. Os lançamentos dela ficaram sem categoria.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:60', Rule::unique('categories', 'name')->where('user_id', $request->user()->id)->ignore($ignoreId),
            ],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'color'    => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [
            'name.unique' => 'Você já tem uma categoria com esse nome!',
            'color.regex' => 'Cor inválida. Use o formato #RRGGBB',
        ]);
    }
}
