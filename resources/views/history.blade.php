@extends('layouts.master')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">
            <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Riwayat Kalkulasi Perjalanan
        </h3>
        <a href="{{ route('map.index') }}" class="btn btn-outline-primary btn-sm shadow-sm">
            <i class="fa-solid fa-map me-1"></i> Kembali ke Peta
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Tanggal</th>
                            <th class="py-3">Rute Lokasi</th>
                            <th class="py-3">Jarak</th>
                            <th class="py-3">Biaya Bensin</th>
                            <th class="py-3">Biaya Kapal</th>
                            <th class="py-3">Biaya Makan</th>
                            <th class="pe-4 py-3">Total Estimasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $h)
                        <tr>
                            <td class="ps-4 text-muted" style="font-size: 0.85rem;">
                                {{ $h->created_at->format('d M Y, H:i') }} WIB
                            </td>
                            <td>
                                <span class="fw-semibold text-dark d-block" style="font-size: 0.95rem;">
                                    <i class="fa-solid fa-location-dot text-danger me-1 small"></i> {{ $h->origin_name }}
                                </span>
                                <span class="text-muted small d-block mt-1">
                                    <i class="fa-solid fa-flag-checkered text-success me-1 small"></i> {{ $h->destination_name }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark rounded-pill fw-medium">
                                    {{ number_format($h->distance_km, 1, ',', '.') }} km
                                </span>
                            </td>
                            <td class="text-secondary">Rp {{ number_format($h->fuel_cost, 0, ',', '.') }}</td>
                            <td class="text-secondary">Rp {{ number_format($h->ferry_cost, 0, ',', '.') }}</td>
                            <td class="text-secondary">Rp {{ number_format($h->food_cost, 0, ',', '.') }}</td>
                            <td class="pe-4 fw-bold text-success" style="font-size: 1.05rem;">
                                Rp {{ number_format($h->total_cost, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fa-3x mb-3 text-secondary d-block"></i>
                                Belum ada riwayat perjalanan yang disimpan dari peta utama.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection