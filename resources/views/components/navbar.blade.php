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
                    <a class="nav-link" href="#">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('faq.index') }}">FAQ</a>
                </li>
            </ul>
            <div class="d-flex ms-auto">
                <a class="btn btn-outline-primary me-2" href="#">Login</a>
                <a class="btn btn-primary" href="#">Register</a>
            </div>
        </div>
    </div>
</nav>

