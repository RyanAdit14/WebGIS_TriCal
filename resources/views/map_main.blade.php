@extends('layouts.master')

@section('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <style>
        #map { height: calc(100vh - 56px); width: 100%; z-index: 1; }
        #panel-ui {
            position: absolute; top: 76px; left: 20px; width: 350px;
            max-height: calc(100vh - 100px); overflow-y: auto; z-index: 1000;
            background: white; padding: 20px; border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .leaflet-routing-container { display: none !important; }
        .result-label { font-size: 0.9rem; color: #6c757d; }
        .result-value { font-weight: bold; color: #dc3545; }
    </style>
@endsection

@section('content')
    <div id="panel-ui">
        <h4 class="mb-4 text-primary fw-bold"><i class="fa-solid fa-route me-2"></i>Control Board</h4>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Kendaraan</label>
            <select id="vehicle_id" class="form-select shadow-sm">
                @foreach($vehicles as $v)
                    <option value="{{ $v->id }}">{{ $v->model_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Bahan Bakar</label>
            <select id="fuel_id" class="form-select shadow-sm">
                @foreach($fuels as $f)
                    <option value="{{ $f->id }}">{{ $f->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="row mb-3">
            <div class="col-6">
                <label class="form-label fw-semibold">Penumpang</label>
                <input type="number" id="passengers" class="form-control shadow-sm" value="4" min="1">
            </div>
            <div class="col-6">
                <label class="form-label fw-semibold">Jml Stop</label>
                <input type="number" id="stops_count" class="form-control shadow-sm" value="2" min="0">
            </div>
        </div>

        <hr>

        <h5 class="text-secondary fw-bold mb-3">Ringkasan Biaya</h5>
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <span class="result-label">Jarak Tempuh</span>
                <span id="res-distance" class="badge bg-info rounded-pill">0 km</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <span class="result-label">Biaya Bensin</span>
                <span id="res-fuel-cost" class="result-value">Rp 0</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <div>
                    <span class="result-label">Biaya Kapal</span>
                    <small id="res-straits" class="d-block text-muted" style="font-size: 0.75rem;"></small>
                </div>
                <span id="res-ferry-cost" class="result-value">Rp 0</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                <div>
                    <span class="result-label">Biaya Makan</span>
                    <small id="res-stops-label" class="d-block text-muted" style="font-size: 0.75rem;"></small>
                </div>
                <span id="res-food-cost" class="result-value">Rp 0</span>
            </li>
        </ul>

        <div class="alert alert-success border-0 shadow-sm">
            <strong class="text-uppercase small">Total Est. Biaya:</strong>
            <h3 id="res-total-cost" class="fw-bold mb-0 mt-1">Rp 0</h3>
        </div>
        
        <button id="btn-simpan" class="btn btn-primary w-100 shadow-sm mt-2" disabled>
            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perjalanan
        </button>
    </div>

    <div id="map"></div>
@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    <script>
        // Bungkus dalam DOMContentLoaded agar dieksekusi setelah semua HTML selesai di-render
        document.addEventListener('DOMContentLoaded', function() {
            
            // Ambil Token CSRF untuk keamanan API
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const map = L.map('map').setView([-6.2000, 106.8166], 7);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

            let currentDistanceKm = 0;
            let currentRouteGeoJSON = null;
            let currentFerryCount = 0;
            let rawCosts = { fuel: 0, ferry: 0, food: 0, total: 0 }; // Untuk disimpan ke DB

            const routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(-6.2000, 106.8166),
                    L.latLng(-6.9147, 107.6098)
                ],
                routeWhileDragging: true
            }).addTo(map);

            routingControl.on('routesfound', function(e) {
                const routes = e.routes;
                currentDistanceKm = routes[0].summary.totalDistance / 1000;

                let ferryDetected = 0;
                routes[0].instructions.forEach(instr => {
                    if (instr.text.toLowerCase().includes('ferry') || instr.text.toLowerCase().includes('kapal')) {
                        ferryDetected++;
                    }
                });
                currentFerryCount = ferryDetected;
                
                currentRouteGeoJSON = {
                    "type": "LineString",
                    "coordinates": routes[0].coordinates.map(c => [c.lng, c.lat])
                };

                calculateCost();
            });

            // Binding Input UI
            const inputs = ['vehicle_id', 'fuel_id', 'passengers', 'stops_count'];
            inputs.forEach(id => {
                document.getElementById(id).addEventListener('input', calculateCost);
            });

            function calculateCost() {
                if (!currentDistanceKm || currentDistanceKm === 0) return;

                const payload = {
                    distance_km: currentDistanceKm,
                    vehicle_id: document.getElementById('vehicle_id').value,
                    fuel_id: document.getElementById('fuel_id').value,
                    passengers: parseInt(document.getElementById('passengers').value) || 1,
                    stops_count: parseInt(document.getElementById('stops_count').value) || 0,
                    ferry_count: currentFerryCount,
                    route_geojson: currentRouteGeoJSON
                };

                fetch("{{ route('api.calculate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => {
                    if (!res.ok) throw new Error("Terjadi kesalahan pada server");
                    return res.json();
                })
                .then(data => {
                    // Update raw data untuk keperluan database
                    rawCosts = {
                        fuel: data.fuel_cost || 0,
                        ferry: data.ferry_cost || 0,
                        food: data.food_cost || 0,
                        total: data.total_estimated_cost || 0
                    };

                    // Update UI 
                    document.getElementById('res-distance').innerText = (data.distance_km || 0) + " km";
                    document.getElementById('res-fuel-cost').innerText = formatRupiah(rawCosts.fuel);
                    document.getElementById('res-ferry-cost').innerText = formatRupiah(rawCosts.ferry);
                    document.getElementById('res-food-cost').innerText = formatRupiah(rawCosts.food);
                    document.getElementById('res-total-cost').innerText = formatRupiah(rawCosts.total);

                    document.getElementById('res-stops-label').innerText = `(${payload.stops_count}x stop)`;
                    document.getElementById('res-straits').innerText = data.ferry_count > 0 ? `(${data.ferry_count}x penyeberangan)` : '';

                    // Aktifkan tombol simpan
                    document.getElementById('btn-simpan').removeAttribute('disabled');
                })
                .catch(err => console.error("Error Calculation:", err));
            }

            function formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka || 0);
            }

            // Fungsi Klik Tombol Simpan
            document.getElementById('btn-simpan').addEventListener('click', function() {
                this.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Menyimpan...';
                this.setAttribute('disabled', 'true');

                fetch("{{ route('history.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        distance: currentDistanceKm,
                        fuel_cost: rawCosts.fuel,
                        ferry_cost: rawCosts.ferry,
                        food_cost: rawCosts.food,
                        total_cost: rawCosts.total,
                        origin: "Titik Peta Awal", 
                        destination: "Titik Peta Tujuan"
                    })
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    this.innerHTML = '<i class="fa-solid fa-check me-2"></i>Tersimpan';
                    setTimeout(() => {
                        this.innerHTML = '<i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perjalanan';
                        this.removeAttribute('disabled');
                    }, 3000);
                })
                .catch(err => {
                    alert("Gagal menyimpan riwayat. Periksa koneksi.");
                    this.innerHTML = '<i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perjalanan';
                    this.removeAttribute('disabled');
                });
            });

        });
    </script>
@endsection