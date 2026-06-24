<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MudikGIS Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @yield('styles')
    <style>
        :root {
            /* Dark Turquoise */
            --bs-primary: #074940;
            --bs-primary-rgb: 7, 73, 64;
            --bs-dark: #0a6b5d; /* Diubah menjadi sedikit lebih cerah */
            --bs-dark-rgb: 10, 107, 93;
            
            /* Light Orange */
            --bs-light: #fff3ea;
            --bs-light-rgb: 255, 243, 234;
            --bs-body-bg: #fff3ea;
            --bs-body-bg-rgb: 255, 243, 234;
            --bs-info: #fff3ea;
            --bs-info-rgb: 255, 243, 234;
        }

        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: #05332c !important;
            border-color: #05332c !important;
        }

        .btn-info {
            background-color: var(--bs-light);
            border-color: var(--bs-light);
            color: var(--bs-primary) !important;
            font-weight: 600;
        }
        .btn-info:hover, .btn-info:focus, .btn-info:active {
            background-color: #ffe4cd !important;
            border-color: #ffe4cd !important;
            color: var(--bs-primary) !important;
        }

        .btn-outline-info {
            color: var(--bs-light);
            border-color: var(--bs-light);
        }
        .btn-outline-info:hover, .btn-outline-info:focus, .btn-outline-info:active {
            background-color: var(--bs-light) !important;
            color: var(--bs-primary) !important;
        }

        .text-info {
            color: var(--bs-light) !important;
        }

        /* Ensure cards and panels have good contrast against light orange body */
        .card, #panel-ui, .bg-white {
            background-color: #ffffff !important;
        }

        /* Animations */
        @keyframes slideInLeft {
            0% { transform: translateX(-100px); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes fadeInUp {
            0% { transform: translateY(30px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        @keyframes pulseSoft {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .animate-slide-in-left {
            opacity: 0;
            animation: slideInLeft 1s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
        }
        
        .animate-fade-in-up {
            opacity: 0;
            animation: fadeInUp 0.8s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
        }

        .animate-pulse-hover:hover {
            animation: pulseSoft 2s infinite ease-in-out;
        }

        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        .delay-400 { animation-delay: 400ms; }
        .delay-500 { animation-delay: 500ms; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('landing') }}">
                <img src="{{ asset('images/logo.png') }}" alt="TriCal Logo" height="35" class="me-2">
                <span class="fw-bold text-light" style="letter-spacing: 0.5px;">"TriCal" Trip Calculator</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
               <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('map.index') }}">Peta Utama</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('history.index') }}">Riwayat Saya</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-info" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-info ms-lg-3" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-info text-white ms-lg-2" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>