@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

    <style>
        :root {
            --ap-primary: #2C5A8C;
            --ap-primary-dark: #1E3F63;
            --ap-cream: #F5F6F8;
            --ap-ink: #202733;
            --ap-accent: #D97B4F;
            --ap-line: #E2E5EB;
        }

        body {
            background-color: var(--ap-cream);
        }

        .ap-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ===== Sidebar ===== */
        .ap-sidebar {
            width: 250px;
            flex-shrink: 0;
            background: var(--ap-primary-dark);
            color: #fff;
            display: flex;
            flex-direction: column;
        }

        .ap-sidebar .brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            display: flex;
            align-items: center;
            gap: .65rem;
        }

        .ap-sidebar .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--ap-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
        }

        .ap-sidebar .brand-text small {
            display: block;
            color: rgba(255, 255, 255, .6);
            font-size: .72rem;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .ap-nav {
            flex: 1;
            padding: 1.25rem .75rem;
        }

        .ap-nav .nav-eyebrow {
            font-size: .68rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .4);
            padding: 0 .75rem;
            margin-bottom: .5rem;
        }

        .ap-nav a {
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

        .ap-nav a i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .ap-nav a:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .ap-nav a.active {
            background: var(--ap-primary);
            color: #fff;
            font-weight: 600;
        }

        .ap-sidebar-footer {
            padding: .9rem .75rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, .12);
        }

        .ap-sidebar-footer form button {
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

        .ap-sidebar-footer form button:hover {
            background: rgba(255, 255, 255, .1);
        }

        /* ===== Main column ===== */
        .ap-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .ap-topbar {
            background: #fff;
            border-bottom: 1px solid var(--ap-line);
            padding: .9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .ap-topbar .toggle-btn {
            display: none;
            border: 1px solid var(--ap-line);
            background: #fff;
            border-radius: .5rem;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            color: var(--ap-ink);
        }

        .ap-topbar .admin-chip {
            display: flex;
            align-items: center;
            gap: .6rem;
            background: var(--ap-cream);
            border: 1px solid var(--ap-line);
            border-radius: 999px;
            padding: .3rem .9rem .3rem .3rem;
        }

        .ap-topbar .admin-chip .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--ap-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            font-weight: 600;
        }

        .ap-content {
            flex: 1;
            padding: 1.75rem 1.5rem 3rem;
        }

        .ap-content-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ===== Alerts ===== */
        .ap-content .alert {
            border: none;
            border-left: 4px solid;
            border-radius: .6rem;
        }

        .ap-content .alert-success {
            border-left-color: var(--ap-primary);
            background: #E7EEF5;
            color: var(--ap-primary-dark);
        }

        .ap-content .alert-danger {
            border-left-color: var(--ap-accent);
            background: #FBEDE6;
            color: #8A3F1F;
        }

        /* ===== Mobile ===== */
        @media (max-width: 991.98px) {
            .ap-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 1045;
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .ap-sidebar.is-open {
                transform: translateX(0);
            }

            .ap-topbar .toggle-btn {
                display: inline-flex;
            }

            .ap-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .35);
                z-index: 1040;
            }

            .ap-overlay.is-open {
                display: block;
            }

            .ap-content {
                padding: 1.25rem 1rem 2.5rem;
            }
        }

        @media (max-width: 575.98px) {
            body {
                overflow-x: hidden;
            }

            .ap-shell,
            .ap-main,
            .ap-content-inner {
                width: 100%;
                min-width: 0;
            }

            .ap-topbar {
                padding: .65rem .75rem;
                gap: .5rem;
            }

            .ap-topbar > div:first-child {
                min-width: 0;
                gap: .5rem !important;
            }

            .ap-topbar .admin-chip {
                max-width: 45%;
                padding-right: .55rem;
            }

            .ap-topbar .admin-chip span {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .ap-content {
                padding: 1rem .75rem 2rem;
            }

            .ap-content h4 {
                font-size: 1.15rem;
            }

            .ap-content .card-body {
                padding: .85rem;
            }

            .ap-content img {
                max-width: 100%;
                height: auto;
            }

            .ap-content input,
            .ap-content select,
            .ap-content textarea {
                min-width: 0;
                max-width: 100%;
            }

            .ap-content .table-responsive {
                margin-right: -.25rem;
                margin-left: -.25rem;
            }
        }
    </style>

    <div class="ap-shell">

        {{-- Overlay untuk mobile --}}
        <div class="ap-overlay" id="apOverlay"></div>

        {{-- Sidebar --}}
        <aside class="ap-sidebar" id="apSidebar">
            <div class="brand">
                <div class="brand-mark">
                    <img src="/img/image.png" alt="logo" width="40" style="border-radius: 30%;">
                </div>
                <div class="brand-text">
                    <span class="fw-semibold">Sarana Pengaduan</span>
                    <small>Panel Admin</small>
                </div>
            </div>

            <nav class="ap-nav">
                <div class="nav-eyebrow">Menu</div>

                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <a href="{{ route('admin.siswa.index') }}"
                    class="{{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Siswa
                </a>

                <a href="{{ route('admin.kategori.index') }}"
                    class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>

                <a href="{{ route('admin.aspirasi.index') }}"
                    class="{{ request()->routeIs('admin.aspirasi.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i> Data Aspirasi
                </a>
            </nav>

            <div class="ap-sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <div class="ap-main">

            <div class="ap-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="toggle-btn" id="apToggle" type="button">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <div class="fw-semibold" style="color: var(--ap-ink)">@yield('title', 'Admin')</div>
                        <small class="text-muted">Sarana Pengaduan Sekolah</small>
                    </div>
                </div>

                <div class="admin-chip">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    <span class="small fw-medium" style="color: var(--ap-ink)">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                </div>
            </div>

            <div class="ap-content">
                <div class="ap-content-inner">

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

                    @yield('admin')

                </div>
            </div>

        </div>

    </div>

    <script>
        (function() {
            const sidebar = document.getElementById('apSidebar');
            const overlay = document.getElementById('apOverlay');
            const toggle = document.getElementById('apToggle');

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
