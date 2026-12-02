<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Student Management') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; color: #1f2937; }
        .app-navbar { background: #172033; box-shadow: 0 4px 18px rgba(23, 32, 51, .12); }
        .app-navbar .navbar-brand { font-weight: 700; letter-spacing: -.2px; }
        .app-navbar .nav-link { color: rgba(255,255,255,.72); border-radius: .5rem; padding: .55rem .8rem; }
        .app-navbar .nav-link.active, .app-navbar .nav-link:hover { color: #fff; background: rgba(255,255,255,.1); }
        .dashboard-card { border: 0; border-radius: 1rem; box-shadow: 0 8px 28px rgba(31, 41, 55, .08); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('students.index') }}">
                <span class="d-inline-flex align-items-center justify-content-center bg-primary rounded-3" style="width:38px;height:38px;">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                Student Management
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                        <i class="bi bi-grid-1x2-fill me-1"></i> Students
                    </a>
                    <a class="nav-link" href="{{ route('students.create') }}">
                        <i class="bi bi-person-plus-fill me-1"></i> Add Student
                    </a>
                    @auth
                        <span class="nav-link d-none d-lg-block">
                            <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link border-0 bg-transparent">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
