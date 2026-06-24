<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TravelDataSeeder extends Seeder
{
    public function run(): void
    {
        // Data BBM
        
        DB::table('fuels')->insert([
            ['name' => 'Pertalite', 'price_per_liter' => 10000.00, 'created_at' => now()],
            ['name' => 'Pertamax', 'price_per_liter' => 12500.00, 'created_at' => now()],
            ['name' => 'Dexlite', 'price_per_liter' => 14500.00, 'created_at' => now()],
        ]);

        // Data Kendaraan
      
        DB::table('vehicle_types')->insert([
            ['model_name' => 'Mobil Keluarga / MPV (Avanza/Xenia)', 'efficiency_kml' => 12.00, 'created_at' => now()],
            ['model_name' => 'Mobil LCGC (Agya/Brio)', 'efficiency_kml' => 16.00, 'created_at' => now()],
            ['model_name' => 'SUV Besar (Pajero/Fortuner Diesel)', 'efficiency_kml' => 10.00, 'created_at' => now()],
        ]);
        
       

        // Masukkan data dengan koordinat yang benar (Bujur, Lintang)
        DB::statement("INSERT INTO rest_areas (name, category, location, created_at) VALUES 
            ('Rest Area KM 57', 'Rest Area', ST_GeomFromText('POINT(107.3236 -6.3888)', 4326), now()),
            ('Kopi Kenangan KM 57', 'Coffee Shop', ST_GeomFromText('POINT(107.3238 -6.3885)', 4326), now())
        ");
    }
}