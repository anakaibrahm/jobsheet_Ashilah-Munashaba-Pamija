<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand fw-bold" href="/">
            NexaPhone
        </a>

        {{-- Mobile Toggle --}}
        <button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarGuest">

            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu --}}
        <div class="collapse navbar-collapse" id="navbarGuest">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/katalog">
                        Katalog HP
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/tentang">
                        Tentang
                    </a>
                </li>

            </ul>

            {{-- Tombol --}}
            <div class="d-flex gap-2">

                <a href="{{ route('login') }}" class="btn btn-outline-light px-4">
                    Masuk
                </a>

                <a href="{{ route('register') }}" class="btn btn-warning px-4 fw-semibold">
                    Daftar
                </a>

            </div>

        </div>
    </div>
</nav>