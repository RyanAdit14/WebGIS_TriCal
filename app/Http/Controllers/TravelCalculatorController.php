<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TravelCalculatorController extends Controller
{
   public function calculate(Request $request)
    {
        // Ambil data input dengan nilai default jika kosong
        $distance = (float) $request->input('distance_km', 0);
        $fuelId = $request->input('fuel_id');
        $vehicleId = $request->input('vehicle_id');
        
        // Pastikan variabel ini diambil dari request
        $passengers = (int) $request->input('passengers', 0);
        $stopsCount = (int) $request->input('stops_count', 0);
        $ferryCount = (int) $request->input('ferry_count', 0);

        $fuel = DB::table('fuels')->where('id', $fuelId)->first();
        $vehicle = DB::table('vehicle_types')->where('id', $vehicleId)->first();

        // 1. Hitung Biaya Bensin
        $fuelCost = 0;
        if ($vehicle && $fuel && $vehicle->efficiency_kml > 0) {
            $litersNeeded = $distance / $vehicle->efficiency_kml;
            $fuelCost = $litersNeeded * $fuel->price_per_liter;
        }

        // 2. Hitung Biaya Makan (Logika: Orang x Berhenti x Harga)
        $pricePerMeal = 50000;
        $foodCost = $passengers * $stopsCount * $pricePerMeal;

        // 3. Hitung Biaya Kapal
        $ferryCost = $ferryCount * 300000;

        // Total
        $totalCost = $fuelCost + $foodCost + $ferryCost;
        $pois = [];

        return response()->json([
            'distance_km' => round($distance, 2),
            'liters_needed' => round($litersNeeded, 2), // Pastikan ini ada
            'fuel_cost' => round($fuelCost),
            'ferry_cost' => round($ferryCost),
            'ferry_count' => $ferryCount,
            'food_cost' => round($foodCost),
            'total_estimated_cost' => round($totalCost),
            'pois' => $pois
        ]);
    }
}