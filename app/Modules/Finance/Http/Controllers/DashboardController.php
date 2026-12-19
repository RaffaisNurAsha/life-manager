<?php

namespace App\Modules\Finance\Http\Controllers;

use App\Modules\Finance\Enums\GoalStatus;
use App\Modules\Finance\Models\ActivityRecord;
use App\Modules\Finance\Models\Expense;
use App\Modules\Finance\Models\Income;
use App\Modules\Finance\Models\SavingsGoal;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController
{
    public function __invoke(): Response
    {
        $month = now();

        $expense = (int) Expense::query()->inMonth($month)->sum('amount');
        $income = (int) Income::query()->inMonth($month)->sum('amount');

        $byCategory = Expense::query()
            ->inMonth($month)
            ->selectRaw('expense_category_id, SUM(amount) AS total')
            ->groupBy('expense_category_id')
            ->orderByDesc('total')
            ->with('category:id,name')
            ->get()
            ->map(fn ($r) => [
                'name' => $r->category?->name ?? 'Lainnya',
                'total' => (int) $r->total,
            ]);

        $goals = SavingsGoal::query()
            ->withBalance()
            ->where('status', GoalStatus::Active->value)
            ->get()
            ->map(fn (SavingsGoal $g) => [
                'id' => $g->id,
                'name' => $g->name,
                'target' => $g->target_amount,
                'balance' => $g->balance,
            ]);

        $care = ActivityRecord::query()
            ->with('category')
            ->latest('occurred_at')
            ->limit(3)
            ->get()
            ->map(fn (ActivityRecord $r) => [
                'id' => $r->id,
                'name' => $r->name,
                'category' => $r->category?->name,
                'when' => $r->relative_time,
            ]);

        return Inertia::render('finance/dashboard', [
            'month' => $month->copy()->locale('id')->translatedFormat('F Y'),
            'summary' => [
                'income' => $income,
                'expense' => $expense,
                'net' => $income - $expense,
                'savings' => (int) $goals->sum('balance'),
            ],
            'byCategory' => $byCategory,
            'goals' => $goals,
            'care' => $care,
        ]);
    }
}
