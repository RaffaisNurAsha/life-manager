<?php

namespace App\Core\Actions;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Finance\Models\ActivityCategory;
use App\Modules\Finance\Models\ExpenseCategory;
use App\Modules\Finance\Models\IncomeSource;

/** Kategori bawaan untuk pengguna baru. Bisa diubah sendiri di Settings. */
class SeedUserDefaults
{
    public function __invoke(User $user): void
    {
        $expense = ['Makanan', 'Transportasi', 'Kebutuhan Kuliah', 'Rokok', 'Tagihan', 'Hiburan', 'Lainnya'];
        $income = ['Uang saku', 'Freelance', 'Beasiswa', 'Lainnya'];
        $activity = [
            ['name' => 'Ganti oli', 'tracks_amount' => true],
            ['name' => 'Servis motor', 'tracks_amount' => true],
            ['name' => 'Ganti ban', 'tracks_amount' => true],
            ['name' => 'Potong rambut', 'tracks_amount' => true],
        ];

        Model::unguarded(function () use ($user, $expense, $income, $activity) {
        foreach ($expense as $name) {
            ExpenseCategory::withoutGlobalScopes()->firstOrCreate(['user_id' => $user->id, 'name' => $name]);
        }
        foreach ($income as $name) {
            IncomeSource::withoutGlobalScopes()->firstOrCreate(['user_id' => $user->id, 'name' => $name]);
        }
        foreach ($activity as $row) {
            ActivityCategory::withoutGlobalScopes()->firstOrCreate(['user_id' => $user->id, 'name' => $row['name']], $row);
        }
        });
    }
}
