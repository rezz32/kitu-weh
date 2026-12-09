<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TARTARUS DB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,700;0,900;1,800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --p3r-abyss: #050b1a;
            --p3r-navy: #0a1938;
            --p3r-blue: #123c82;
            --p3r-cyan: #00e5ff;
            --p3r-electric: #38b6ff;
            --p3r-white: #f4f9ff;
            --p3r-crimson: #ff2a55;
        }

        body {
            background-color: var(--p3r-abyss);
            color: var(--p3r-white);
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image:
                radial-gradient(circle at 85% 15%, rgba(0, 229, 255, 0.14) 0%, transparent 45%),
                radial-gradient(circle at 15% 85%, rgba(18, 60, 130, 0.35) 0%, transparent 50%),
                linear-gradient(135deg, #050b1a 0%, #091530 100%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        .navbar-p3r {
            background: rgba(8, 19, 44, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 2px solid var(--p3r-cyan);
            box-shadow: 0 6px 25px rgba(0, 229, 255, 0.18);
            padding: 0.85rem 0;
            position: relative;
            z-index: 10;
        }

        .navbar-brand-p3r {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-style: italic;
            font-size: 1.6rem;
            letter-spacing: 1.5px;
            color: var(--p3r-white) !important;
            text-transform: uppercase;
            display: flex;
            align-items: center;
        }

        .brand-badge {
            background: var(--p3r-cyan);
            color: var(--p3r-abyss);
            font-size: 0.7rem;
            font-weight: 900;
            padding: 2px 7px;
            margin-left: 8px;
            clip-path: polygon(12% 0, 100% 0, 88% 100%, 0% 100%);
        }

        .nav-link-p3r {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9ab8e8 !important;
            margin: 0 0.35rem;
            padding: 0.55rem 1.35rem !important;
            clip-path: polygon(10% 0%, 100% 0%, 90% 100%, 0% 100%);
            transition: all 0.2s ease;
        }

        .nav-link-p3r:hover,
        .nav-link-p3r.active {
            color: var(--p3r-abyss) !important;
            background: var(--p3r-cyan);
        }

        .p3r-content-wrapper {
            position: relative;
            z-index: 2;
        }

        .card {
            background: rgba(10, 25, 56, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(56, 182, 255, 0.35);
            border-left: 5px solid var(--p3r-cyan);
            border-radius: 2px;
            box-shadow: 0 15px 35px rgba(2, 6, 18, 0.85);
        }

        .card-header {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            background: linear-gradient(90deg, rgba(0, 229, 255, 0.22) 0%, rgba(10, 25, 56, 0) 100%);
            border-bottom: 1px solid rgba(0, 229, 255, 0.3);
            color: var(--p3r-white);
            padding: 1rem 1.25rem;
        }

        .btn-p3r-primary, .btn-p3r-info, .btn-p3r-danger, .btn-p3r-success, .btn-p3r-secondary {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-radius: 0;
            clip-path: polygon(8% 0%, 100% 0%, 92% 100%, 0% 100%);
            padding: 0.4rem 1rem;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            border: none;
        }

        .btn-p3r-primary { background: var(--p3r-cyan); color: var(--p3r-abyss); }
        .btn-p3r-info { background: var(--p3r-blue); color: var(--p3r-white); }
        .btn-p3r-danger { background: var(--p3r-crimson); color: #ffffff; }
        .btn-p3r-success { background: #00f5a0; color: var(--p3r-abyss); }
        .btn-p3r-secondary {
            background: linear-gradient(135deg, #2b1117 0%, #120709 100%);
            color: #ff8fa3;
            border: 1px solid rgba(255, 42, 85, 0.4);
        }

    </style>
</head>
<body>
    @php
        $isAdmin = Auth::guard('admin')->check();
        $isWebUser = Auth::guard('web')->check();
        $activeUser = Auth::guard('admin')->user() ?? Auth::guard('web')->user();
    @endphp

    <nav class="navbar navbar-expand-lg navbar-p3r">
        <div class="container">
            <a class="navbar-brand navbar-brand-p3r" href="{{ ($isAdmin || $isWebUser) ? route('murids.index') : route('login') }}">
                <i class="fa-solid fa-moon me-2 text-info"></i>TARTARUS
                <span class="brand-badge">DB</span>
            </a>

            <button class="navbar-toggler border-info" type="button" data-bs-toggle="collapse" data-bs-target="#p3rNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="p3rNavbar">
                <ul class="navbar-nav ms-auto align-items-center">
                    @if ($isAdmin || $isWebUser)
                        <li class="nav-item">
                            <a class="nav-link nav-link-p3r {{ request()->routeIs('murids.*') ? 'active' : '' }}"
                               href="{{ route('murids.index') }}">
                                <i class="fa-solid fa-user-graduate me-1"></i> Murids
                            </a>
                        </li>

                        @if ($isAdmin)
                            <li class="nav-item">
                                <a class="nav-link nav-link-p3r {{ request()->routeIs('rombels.*') ? 'active' : '' }}"
                                   href="{{ route('rombels.index') }}">
                                    <i class="fa-solid fa-layer-group me-1"></i> Rombels
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-p3r {{ request()->routeIs('rayons.*') ? 'active' : '' }}"
                                   href="{{ route('rayons.index') }}">
                                    <i class="fa-solid fa-compass me-1"></i> Rayons
                                </a>
                            </li>
                        @endif

                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0 d-flex align-items-center gap-2">
                            <span class="text-info fw-bold small text-uppercase" style="font-family: 'Montserrat', sans-serif; letter-spacing: 0.5px;">
                                <i class="fa-solid fa-user-shield me-1"></i> {{ $activeUser->name }}
                            </span>

                            <form action="{{ $isAdmin ? route('admin.logout') : route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-p3r-danger btn-sm">
                                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link nav-link-p3r {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                                    <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                                </a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link nav-link-p3r {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">
                                    <i class="fa-solid fa-user-plus me-1"></i> Register
                                </a>
                            </li>
                        @endif
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5 p3r-content-wrapper">
        @yield('content')
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.querySelectorAll('.modal').forEach(modal => {
        document.body.appendChild(modal);
    });
</script>
</body>
</html>