<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Jenis BBM
        Schema::create('fuels', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Pertalite, Pertamax, Solar
            $table->decimal('price_per_liter', 10, 2);
            $table->timestamps();
        });

        // 2. Tabel Tipe Kendaraan / Konsumsi BBM
        Schema::create('vehicle_types', function (Blueprint $table) {
            $table->id();
            $table->string('model_name'); // Avanza, Pajero, dll
            $table->decimal('efficiency_kml', 5, 2); // Contoh: 12.5 km/liter
            $table->timestamps();
        });

        // 3. Tabel Rest Area / POI (Menggunakan Tipe Data Geometri PostGIS)
        Schema::create('rest_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Restaurant, Coffee Shop, Gas Station, Rest Area
            $table->timestamps();
        });

        // Menambahkan kolom spasial POINT untuk koordinat Rest Area lewat Raw SQL
        DB::statement('ALTER TABLE rest_areas ADD COLUMN location GEOMETRY(Point, 4326)');
    }

    public function down(): void
    {
        Schema::dropIfExists('rest_areas');
        Schema::dropIfExists('vehicle_types');
        Schema::dropIfExists('fuels');
    }
};
