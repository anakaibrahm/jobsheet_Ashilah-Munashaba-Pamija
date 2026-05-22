<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexaPhone</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    @include('layouts.guest.navbar')

    {{-- Main --}}
    <main class="main-content flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0">
                © 2026 NexaPhone. All Rights Reserved.
            </p>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>