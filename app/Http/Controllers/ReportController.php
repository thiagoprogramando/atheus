<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller {
    
    private const PALETTE = ['#144C44', '#2E7D6F', '#0D0D04', '#5E5E55', '#7FB3A8'];
    private const NEUTRAL = '#9A9A90';

    public function budget(Request $request, Budget $budget) {

        // Gate::authorize('view', $budget); // qualquer papel pode ver o relatório
        $wallets    = $request->user()->wallets()->withSpent()->orderBy('name')->get();
        $categories = $request->user()->categories;

        $budget->load([
            'items.entries' => fn ($q) => $q->with([
                'user:id,name',
                'wallet:id,user_id,name,deleted_at',
                'category:id,name,color',
            ]),
        ]);

        $userId = (int) $request->user()->id;
        $base   = Money::n($budget->base_amount);
        $items  = $budget->items->map(function ($item) {
            $itemBase = Money::n($item->base_amount);
            $spent    = $item->entries->reduce(fn ($c, $e) => Money::add($c, $e->amount), '0.00');
            $over     = bccomp($spent, $itemBase, 2) > 0;

            return (object) [
                'name'   => $item->name,
                'base'   => $itemBase,
                'spent'  => $spent,
                'left'   => Money::sub($itemBase, $spent),
                'over'   => $over,
                'overBy' => $over ? Money::sub($spent, $itemBase) : '0.00',
                'count'  => $item->entries->count(),
            ];
        });
        $spentTotal = $items->reduce(fn ($c, $i) => Money::add($c, $i->spent), '0.00');
        $allocated  = $items->reduce(fn ($c, $i) => Money::add($c, $i->base), '0.00');
        $loss       = $items->reduce(fn ($c, $i) => Money::add($c, $i->overBy), '0.00'); 
        $overCount  = $items->where('over', true)->count();
        $balance    = Money::sub($base, $spentTotal);                              
        $rows       = $budget->items->flatMap(fn ($item) => $item->entries->map(fn ($e) => $e->setRelation('item', $item)))->sortBy([['occurred_on', 'desc'], ['id', 'desc']])->values();
        $share      = fn (string $total) => bccomp($spentTotal, '0', 2) > 0 ? max(0, min(100, round((float) $total / (float) $spentTotal * 100, 1))) : 0;
        
        $byCategory = $rows->groupBy(fn ($e) => $e->category_id ?? 0)->map(function ($group) use ($share) {
                $category = $group->first()->category;
                $total    = $group->reduce(fn ($c, $e) => Money::add($c, $e->amount), '0.00');
                return [
                    'label' => $category?->name ?? 'Sem categoria',
                    'color' => $category?->color ?? self::NEUTRAL,
                    'total' => $total,
                    'pct'   => $share($total),
                    'count' => $group->count(),
                ];
            })->sortByDesc(fn ($g) => (float) $g['total'])->values();

        $byWallet = $rows->groupBy(fn ($e) => $e->wallet_id ?? 0)->map(function ($group) use ($share, $userId) {
            $first  = $group->first();
            $wallet = $first->wallet;
            $total  = $group->reduce(fn ($c, $e) => Money::add($c, $e->amount), '0.00');
            $label  = 'Sem carteira';

            if ($wallet) {
                $label = $wallet->name . ($wallet->trashed() ? ' (excluída)' : '');
                if ((int) $wallet->user_id !== $userId) {
                    $label .= ' · ' . ($first->user?->name ?? 'outro participante');
                }
            }

            return [
                'label' => $label,
                'total' => $total,
                'pct'   => $share($total),
                'count' => $group->count(),
                'none'  => ! $wallet,
            ];
        })->sortByDesc(fn ($g) => (float) $g['total'])->values()->map(fn ($g, $i) => $g + [
            'color' => $g['none'] ? self::NEUTRAL : self::PALETTE[$i % count(self::PALETTE)],
        ]);

        return view('App.report', compact('budget', 'base', 'items', 'rows', 'byCategory', 'byWallet', 'spentTotal', 'allocated', 'loss', 'overCount', 'balance', 'wallets', 'categories'));
    }
}