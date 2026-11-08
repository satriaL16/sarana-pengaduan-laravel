@extends('layouts.app')

@section('title', 'Sarana Pengaduan - Home')

@section('content')

    <style>
        :root {
            --sp-primary: #3D6B52;
            --sp-primary-dark: #2B4D3B;
            --sp-cream: #F7F5EF;
            --sp-ink: #23291F;
            --sp-accent: #D97B4F;
            --sp-line: #E4E0D4;
        }

        body {
            background-color: var(--sp-cream);
        }

        .sp-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ===== Sidebar ===== */
        .sp-sidebar {
            width: 250px;
            flex-shrink: 0;
            background: var(--sp-primary-dark);
            color: #fff;
            display: flex;
            flex-direction: column;
        }

        .sp-sidebar .brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
        }

        .sp-sidebar .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--sp-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
        }

        .sp-sidebar .brand-text small {
            display: block;
            color: rgba(255, 255, 255, .6);
            font-size: .72rem;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .sp-nav {
            flex: 1;
            padding: 1.25rem .75rem;
        }

        .sp-nav .nav-eyebrow {
            font-size: .68rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .4);
            padding: 0 .75rem;
            margin-bottom: .5rem;
        }

        .sp-nav a {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .6rem .75rem;
            border-radius: .5rem;
            color: rgba(255, 255, 255, .78);
            text-decoration: none;
            font-size: .92rem;
            margin-bottom: .2rem;
            transition: background .15s ease, color .15s ease;
        }

        .sp-nav a i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .sp-nav a:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .sp-nav a.active {
            background: var(--sp-primary);
            color: #fff;
            font-weight: 600;
        }

        .sp-sidebar-footer {
            padding: .9rem .75rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, .12);
        }

        .sp-sidebar-footer form button {
            width: 100%;
            text-align: left;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .2);
            color: rgba(255, 255, 255, .85);
            border-radius: .5rem;
            padding: .55rem .75rem;
            font-size: .88rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            transition: background .15s ease;
        }

        .sp-sidebar-footer form button:hover {
            background: rgba(255, 255, 255, .1);
        }

        /* ===== Main column ===== */
        .sp-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .sp-topbar {
            background: #fff;
            border-bottom: 1px solid var(--sp-line);
            padding: .9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .sp-topbar .toggle-btn {
            display: none;
            border: 1px solid var(--sp-line);
            background: #fff;
            border-radius: .5rem;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            color: var(--sp-ink);
        }

        .sp-topbar .student-chip {
            display: flex;
            align-items: center;
            gap: .6rem;
            background: var(--sp-cream);
            border: 1px solid var(--sp-line);
            border-radius: 999px;
            padding: .3rem .9rem .3rem .3rem;
        }

        .sp-topbar .student-chip .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--sp-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            font-weight: 600;
        }

        .sp-content {
            flex: 1;
            padding: 1.75rem 1.5rem 3rem;
        }

        .sp-content-inner {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ===== Alerts ===== */
        .sp-content .alert {
            border: none;
            border-left: 4px solid;
            border-radius: .6rem;
        }

        .sp-content .alert-success {
            border-left-color: var(--sp-primary);
            background: #EAF2EC;
            color: var(--sp-primary-dark);
        }

        .sp-content .alert-danger {
            border-left-color: var(--sp-accent);
            background: #FBEDE6;
            color: #8A3F1F;
        }

        /* ===== Mobile ===== */
        @media (max-width: 991.98px) {
            .sp-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 1045;
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sp-sidebar.is-open {
                transform: translateX(0);
            }

            .sp-topbar .toggle-btn {
                display: inline-flex;
            }

            .sp-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .35);
                z-index: 1040;
            }

            .sp-overlay.is-open {
                display: block;
            }

            .sp-content {
                padding: 1.25rem 1rem 2.5rem;
            }
        }

        @media (max-width: 575.98px) {
            body {
                overflow-x: hidden;
            }

            .sp-shell,
            .sp-main,
            .sp-content-inner {
                width: 100%;
                min-width: 0;
            }

            .sp-topbar {
                padding: .65rem .75rem;
                gap: .5rem;
            }

            .sp-topbar > div:first-child {
                min-width: 0;
                gap: .5rem !important;
            }

            .sp-topbar .student-chip {
                max-width: 45%;
                padding-right: .55rem;
            }

            .sp-topbar .student-chip span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .sp-content {
                padding: 1rem .75rem 2rem;
            }

            .sp-content h2 {
                font-size: 1.4rem;
            }

            .sp-content .container {
                width: 100%;
                max-width: 100%;
                padding-left: 0;
                padding-right: 0;
            }

            .sp-content .card-body {
                padding: .85rem;
            }

            .sp-content img {
                max-width: 100%;
                height: auto;
            }

            .sp-content input,
            .sp-content select,
            .sp-content textarea {
                min-width: 0;
                max-width: 100%;
            }

            .sp-content .table-responsive {
                margin-right: -.25rem;
                margin-left: -.25rem;
            }
        }
    </style>

    <div class="sp-shell">

        {{-- Overlay untuk mobile --}}
        <div class="sp-overlay" id="spOverlay"></div>

        {{-- Sidebar --}}
        <aside class="sp-sidebar" id="spSidebar">
            <div class="brand d-flex align-items-center gap-2">
                <div class="brand-mark">
                    <img src="/img/image.png" alt="logo" width="40" style="border-radius: 30%;">
                </div>
                <div class="brand-text">
                    <span class="fw-semibold">Sarana Pengaduan</span>
                    <small>Portal Siswa</small>
                </div>
            </div>

            <nav class="sp-nav">
                <div class="nav-eyebrow">Menu</div>

                <a href="{{ route('siswa.dashboard') }}"
                    class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <a href="{{ route('siswa.aspirasi.index') }}"
                    class="{{ request()->routeIs('siswa.aspirasi.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i> Aspirasi Saya
                </a>

                <a href="{{ route('siswa.history') }}" class="{{ request()->routeIs('siswa.history') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Histori
                </a>
            </nav>

            <div class="sp-sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <div class="sp-main">

            <div class="sp-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="toggle-btn" id="spToggle" type="button">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <div class="fw-semibold" style="color: var(--sp-ink)">@yield('title', 'Siswa')</div>
                        <small class="text-muted">Sarana Pengaduan Sekolah</small>
                    </div>
                </div>

                <div class="student-chip">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}</div>
                    <span class="small fw-medium" style="color: var(--sp-ink)">
                        {{ auth()->user()->name ?? 'Siswa' }}
                    </span>
                </div>
            </div>

            <div class="sp-content">
                <div class="sp-content-inner">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('siswa')

                </div>
            </div>

        </div>

    </div>

    <script>
        (function() {
            const sidebar = document.getElementById('spSidebar');
            const overlay = document.getElementById('spOverlay');
            const toggle = document.getElementById('spToggle');

            function openSidebar() {
                sidebar.classList.add('is-open');
                overlay.classList.add('is-open');
            }

            function closeSidebar() {
                sidebar.classList.remove('is-open');
                overlay.classList.remove('is-open');
            }

            toggle?.addEventListener('click', openSidebar);
            overlay?.addEventListener('click', closeSidebar);
        })();
    </script>

@endsection
