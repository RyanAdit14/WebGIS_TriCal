<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\TravelCalculatorController;
use App\Http\Controllers\TravelHistoryController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

// Semua rute di dalam grup ini WAJIB LOGIN
Route::middleware(['auth'])->group(function () {
    
    // Halaman Peta Utama
    Route::get('/peta', function () {
        $fuels = DB::table('fuels')->get();
        $vehicles = DB::table('vehicle_types')->get();
        return view('map_main', compact('fuels', 'vehicles'));
    })->name('map.index');

    // API Kalkulasi (Dipindah ke sini agar aman dari error CSRF 419)
    Route::post('/api/calculate-cost', [TravelCalculatorController::class, 'calculate'])->name('api.calculate');

    // Fitur Riwayat Perjalanan
    Route::get('/riwayat', [TravelHistoryController::class, 'index'])->name('history.index');
    Route::post('/riwayat/simpan', [TravelHistoryController::class, 'store'])->name('history.store');
});

require __DIR__.'/auth.php';