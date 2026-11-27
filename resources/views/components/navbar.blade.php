<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <div class="d-flex ms-auto">
            <div class="me-auto">
                <img src="{{ asset('images/logo.png') }}" alt="logo" style="max-width: 20%;">
                <a class="navbar-brand" href="{{ route('home') }}" style="font-weight: bold; font-size: 20px; color: #299E63;">Dalang</a>
            </div>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact.create') }}">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ auth()->check() ? route('user.faq') : route('login') }}">FAQ</a>
                </li>
            </ul>
            <div class="d-flex ms-auto">
                @auth
                    <a class="btn btn-outline-success me-2" href="{{ route('dashboard') }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Keluar</button>
                    </form>
                @else
                    <a class="btn btn-outline-primary me-2" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

