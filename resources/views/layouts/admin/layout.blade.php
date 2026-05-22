<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Admin - NexaPhone</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
</head>

<body class="d-flex flex-column min-vh-100">
    <header class="header shadow-sm">
        <div
            class="container-fluid px-4 py-3 d-flex justify-content-between align-items-center"
        >
            <div>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="text-decoration-none text-dark fw-bold h5 mb-0"
                >
                    NexaPhone Admin
                </a>
            </div>

            <div class="dropdown">
                @php
                    $adminUser = session('user');
                @endphp

                <button
                    class="btn btn-outline-secondary dropdown-toggle"
                    type="button"
                    id="adminUserDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <i class="bi bi-person-circle me-1"></i>
                    {{ $adminUser?->nama ?? 'Admin' }}
                </button>

                <ul
                    class="dropdown-menu dropdown-menu-end"
                    aria-labelledby="adminUserDropdown"
                >
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}">
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="d-flex flex-grow-1">
        <nav class="sidebar p-3">
            <div class="mb-4">
                <h6 class="text-uppercase text-white opacity-75">
                    Menu Admin
                </h6>
            </div>

            <ul class="nav nav-pills flex-column gap-2">
                <li class="nav-item">
                    <a
                        class="nav-link {{
                            request()->routeIs('admin.dashboard')
                                ? 'active'
                                : ''
                        }}"
                        href="{{ route('admin.dashboard') }}"
                    >
                        <i class="bi bi-speedometer2 me-2"></i>
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{
                            request()->routeIs('admin.handphone.*')
                                ? 'active'
                                : ''
                        }}"
                        href="{{ route('admin.handphone.index') }}"
                    >
                        <i class="bi bi-phone me-2"></i>
                        Kelola Handphone
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{
                            request()->routeIs('admin.user.*')
                                ? 'active'
                                : ''
                        }}"
                        href="{{ route('admin.user.index') }}"
                    >
                        <i class="bi bi-people me-2"></i>
                        Kelola User
                    </a>
                </li>
            </ul>
        </nav>

        <main class="content flex-grow-1">
            <div class="container-fluid">
                @yield('content')
            </div>
        </main>
    </div>

    <footer class="footer mt-auto">
        <div class="container text-center">
            <p class="mb-0">
                © 2026 NexaPhone. All Rights Reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>