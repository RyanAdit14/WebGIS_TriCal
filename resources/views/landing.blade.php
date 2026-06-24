@extends('layouts.master')

@section('content')
<div class="bg-light py-5 overflow-hidden">
    <div class="container">
        <div class="row align-items-center" style="min-height: 70vh;">
            <div class="col-md-6 animate-fade-in-up">
                <h1 class="display-4 fw-bold text-dark">Mudik Tenang, <br><span class="text-primary">Biaya Terencana.</span></h1>
                <p class="lead text-muted delay-100">WebGIS pertama yang membantu Anda memperkirakan biaya bensin, kapal ferry, dan konsumsi secara real-time berdasarkan rute pilihan Anda.</p>
                <div class="mt-4 delay-200">
                    <a href="{{ route('map.index') }}" class="btn btn-primary btn-lg px-5 py-3 shadow animate-pulse-hover">Mulai Kalkulasi Biaya Perjalanan</a>
                </div>
            </div>
            <div class="col-md-6 text-center mt-5 mt-md-0">
                <img src="{{ asset('images/logo.png') }}" class="img-fluid animate-slide-in-left delay-300" style="max-height: 400px; object-fit: contain;" alt="TriCal Logo">
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row text-center">
        <div class="col-md-4 animate-fade-in-up delay-200">
            <div class="p-4 bg-white rounded shadow-sm h-100 animate-pulse-hover">
                <i class="fa-solid fa-gas-pump fa-3x text-primary mb-3"></i>
                <h5>Estimasi Bensin</h5>
                <p class="text-muted">Hitung otomatis berdasarkan jenis mobil dan bahan bakar Anda.</p>
            </div>
        </div>
        <div class="col-md-4 animate-fade-in-up delay-300">
            <div class="p-4 bg-white rounded shadow-sm h-100 animate-pulse-hover">
                <i class="fa-solid fa-ship fa-3x text-primary mb-3"></i>
                <h5>Deteksi Kapal Otomatis</h5>
                <p class="text-muted">Biaya penyeberangan pulau langsung terhitung saat rute melewati laut.</p>
            </div>
        </div>
        <div class="col-md-4 animate-fade-in-up delay-400">
            <div class="p-4 bg-white rounded shadow-sm h-100 animate-pulse-hover">
                <i class="fa-solid fa-utensils fa-3x text-primary mb-3"></i>
                <h5>Manajemen Konsumsi</h5>
                <p class="text-muted">Atur berapa kali berhenti makan sesuai keinginan Anda.</p>
            </div>
        </div>
    </div>
</div>
@endsection