<?php

namespace App\Http\Controllers;

use App\Models\TravelHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TravelHistoryController extends Controller
{
    public function index()
    {
        // Menampilkan riwayat yang hanya dimiliki oleh user yang sedang login
        $histories = TravelHistory::where('user_id', Auth::id())->latest()->get();
        return view('history', compact('histories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'distance' => 'required|numeric',
            'total_cost' => 'required|numeric',
        ]);

        TravelHistory::create([
            'user_id' => Auth::id(),
            'origin_name' => $request->origin ?? 'Titik Awal',
            'destination_name' => $request->destination ?? 'Titik Tujuan',
            'distance_km' => $request->distance,
            'fuel_cost' => $request->fuel_cost ?? 0,
            'food_cost' => $request->food_cost ?? 0,
            'ferry_cost' => $request->ferry_cost ?? 0,
            'total_cost' => $request->total_cost,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Perjalanan berhasil disimpan ke riwayat!'
        ]);
    }
}