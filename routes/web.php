<?php

use App\Modules\Finance\Http\Controllers\DashboardController as FinanceDashboard;
use App\Modules\Student\Http\Controllers\DashboardController as StudentDashboard;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard Student tetap bernama "dashboard" agar login dan tes bawaan tetap jalan.
    Route::get('dashboard', StudentDashboard::class)->name('dashboard');
    Route::get('finance', FinanceDashboard::class)->name('finance.dashboard');

    // Halaman yang belum dibangun: tampil sebagai "Segera hadir".
    $soon = [
        'student/schedule' => 'Jadwal',
        'student/courses' => 'Mata Kuliah',
        'student/lecturers' => 'Dosen',
        'student/assignments' => 'Tugas',
        'student/history' => 'Riwayat Tugas',
        'finance/cashflow' => 'Pemasukan & Pengeluaran',
        'finance/savings' => 'Tujuan Tabungan',
        'finance/care' => 'Catatan Perawatan',
        'notifications' => 'Notifikasi',
    ];

    foreach ($soon as $uri => $title) {
        Route::inertia($uri, 'coming-soon', ['title' => $title])
            ->name('soon.'.str_replace('/', '.', $uri));
    }
});

require __DIR__.'/settings.php';
