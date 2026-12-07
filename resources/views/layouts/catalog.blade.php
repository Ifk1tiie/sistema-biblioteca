<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Biblioteca Digital') — Sistema de Biblioteca</title>
    <style>
        :root {
            --bg-page: #f1f5f9;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --success: #059669;
        }

        * {
            box-sizing: border-box;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg-page);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
        }

        .brand-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #60a5fa;
            box-shadow: 0 0 12px #60a5fa;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .nav-link {
            text-decoration: none;
            color: #cbd5e1;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 7px 12px;
            border-radius: 9px;
            transition: background 0.15s, color 0.15s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .user-pill {
            font-size: 0.84rem;
            color: #e2e8f0;
            background: rgba(255, 255, 255, 0.08);
            padding: 6px 12px;
            border-radius: 999px;
        }

        .btn,
        .edit,
        .delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 10px;
            border: 0;
            background: var(--primary);
            color: #fff;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.15s, transform 0.08s;
        }

        .btn:hover {
            background: var(--primary-hover);
        }

        .btn-gray {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn-gray:hover {
            background: #cbd5e1;
        }

        .edit {
            background: #f59e0b;
            color: #fff;
        }

        .edit:hover {
            background: #d97706;
        }

        .delete {
            background: var(--danger);
            color: #fff;
        }

        .delete:hover {
            background: var(--danger-hover);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.16);
            color: #fecaca;
            border: 1px solid rgba(248, 113, 113, 0.35);
            padding: 7px 12px;
            border-radius: 9px;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
        }

        .btn-logout:hover {
            background: var(--danger);
            color: #fff;
        }

        .page-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 20px 44px;
            flex: 1;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th, td {
            padding: 11px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            background: var(--surface-soft);
            color: var(--text-muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        /* Tema visual Coffee: solo estilos */
        :root {
            --bg-page: #E8D8C4;
            --surface: #fffaf3;
            --surface-soft: #f4eadc;
            --text-main: #561C24;
            --text-muted: #76565a;
            --border: #ddcbbb;
            --primary: #6D2932;
            --primary-hover: #561C24;
            --danger: #8f3540;
            --danger-hover: #6D2932;
            --success: #6D2932;
            --sidebar-width: 245px;
        }
        body { background: #E8D8C4; color: #561C24; }
        .topbar {
            position: fixed; inset: 0 auto 0 0; width: var(--sidebar-width);
            background: #561C24; border: 0; z-index: 50;
            overflow-x: hidden; overflow-y: auto;
        }
        .topbar-inner {
            min-height: 100%; max-width: none; margin: 0; padding: 26px 18px;
            display: flex; flex-direction: column; flex-wrap: nowrap; align-items: stretch;
            justify-content: flex-start; gap: 24px;
        }
        .brand { color: #E8D8C4; font-size: 1.08rem; padding: 4px 8px 22px; border-bottom: 1px solid rgba(232,216,196,.2); }
        .brand-dot { background: #C7B7A3; box-shadow: 0 0 12px rgba(199,183,163,.55); }
        .nav-links { display: flex; flex-direction: column; flex-wrap: nowrap; align-items: stretch; gap: 7px; }
        .nav-link { color: #E8D8C4; padding: 11px 13px; border-radius: 10px; overflow-wrap: anywhere; }
        .nav-link:hover, .nav-link.active { color: #561C24; background: #C7B7A3; }
        .user-area { margin-top: auto; padding-top: 18px; border-top: 1px solid rgba(232,216,196,.2); align-items: stretch; flex-direction: column; }
        .user-pill { color: #E8D8C4; background: rgba(232,216,196,.12); border-radius: 9px; overflow-wrap: anywhere; }
        .btn-logout { color: #E8D8C4; border-color: rgba(232,216,196,.3); background: rgba(232,216,196,.1); }
        .btn-logout:hover { background: #6D2932; }
        .page-container {
            min-width: 0; max-width: none;
            width: calc(100% - var(--sidebar-width)); margin: 0 0 0 var(--sidebar-width);
            padding: 34px clamp(18px, 3vw, 44px) 48px;
        }
        .btn { background: #6D2932; color: #fffaf3; border-radius: 9px; }
        .btn:hover { background: #561C24; }
        .btn-gray { background: #C7B7A3; color: #561C24; }
        .btn-gray:hover { background: #b9a58e; }
        .edit { background: #C7B7A3; color: #561C24; }
        .edit:hover { background: #b9a58e; }
        .delete { background: #8f3540; }
        .delete:hover { background: #6D2932; }
        table { color: #561C24; }
        th { background: #6D2932; color: #fffaf3; border-color: #6D2932; }
        td { border-bottom-color: #ddcbbb; }
        tr:hover td { background: #f7eee4; }
        input, select, textarea { accent-color: #6D2932; }

        /* Unifica tarjetas y elementos que ya tenían estilos inline */
        [style*="background:#fff"], [style*="background: #fff"] {
            background: #fffaf3 !important;
            border-color: #ddcbbb !important;
        }
        [style*="color:#64748b"], [style*="color: #64748b"] { color: #76565a !important; }
        [style*="color:#1d4ed8"], [style*="color: #1d4ed8"],
        [style*="background:#059669"], [style*="background: #059669"] {
            color: #fffaf3 !important;
            background-color: #6D2932 !important;
        }
        input, select, textarea {
            background-color: #fffaf3;
            color: #561C24;
            border-color: #C7B7A3 !important;
            border-radius: 9px;
        }
        input:focus, select:focus, textarea:focus {
            outline: 2px solid rgba(109,41,50,.2);
            border-color: #6D2932 !important;
        }
        .page-container h1, .page-container h2, .page-container h3 { color: #561C24; }
        .page-container p { color: #76565a; }
        .page-container .table-wrap { border-radius: 12px; }

        .module-filters {
            display: flex; flex-wrap: wrap; align-items: end; gap: 12px 16px;
            padding: 16px; margin-bottom: 18px;
            background: var(--surface); border: 1px solid var(--border); border-radius: 12px;
        }
        .module-filters label {
            display: grid; gap: 5px; flex: 1 1 170px; min-width: 0; max-width: 280px;
            font-size: .875rem; font-weight: 600;
        }
        .module-filters input, .module-filters select {
            width: 100%; min-width: 0; min-height: 42px; padding: 8px 12px;
            border: 1px solid var(--border); font: inherit; font-weight: 400;
        }
        .module-filter-actions { flex: 0 0 100%; }

        @media (max-width: 760px) {
            .topbar { position: relative; width: 100%; max-height: 50vh; }
            .topbar-inner { min-height: 0; padding: 16px; }
            .user-area { margin-top: 0; }
            .page-container { width: 100%; margin: 0; padding: 22px 14px 36px; }
        }
    </style>

    @stack('styles')
</head>
<body class="@yield('body-class')">
@php
    $authUser = auth()->user();
    $navPermissions = $authUser
        ? $authUser->roles()->with('permissions')->get()->pluck('permissions')->flatten()->pluck('name')->unique()
        : collect();
@endphp

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ route(request()->routeIs('home') ? 'home' : 'dashboard') }}" class="brand">
            <span class="brand-dot"></span>
            <span>Biblioteca Digital</span>
        </a>

        @if ($authUser && ! request()->routeIs('home'))
            <nav class="nav-links" aria-label="Navegación principal">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Panel
                </a>

                @if ($navPermissions->contains('ver_libros'))
                    <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                        Catálogo
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_categorias'))
                    <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        Categorías
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_usuarios'))
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        Usuarios
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_estudiantes'))
                    <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        Estudiantes
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_profesores'))
                    <a href="{{ route('professors.index') }}" class="nav-link {{ request()->routeIs('professors.*') ? 'active' : '' }}">
                        Profesores
                    </a>
                @endif

                @if ($navPermissions->contains('reservar_libros'))
                    <a href="{{ route('reservations.index') }}" class="nav-link {{ request()->routeIs('reservations.index', 'reservations.create') ? 'active' : '' }}">
                        Mis reservas y préstamos
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_reservas'))
                    <a href="{{ route('reservations.manage') }}" class="nav-link {{ request()->routeIs('reservations.manage') ? 'active' : '' }}">
                        Gestionar reservas y préstamos
                    </a>
                    <a href="{{ route('reports.reservations') }}" class="nav-link {{ request()->routeIs('reports.reservations*') ? 'active' : '' }}">
                        Reporte de reservas
                    </a>
                    <a href="{{ route('reports.statistics') }}" class="nav-link {{ request()->routeIs('reports.statistics') ? 'active' : '' }}">
                        Estadísticas de préstamos
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_interbibliotecarios'))
                    <a href="{{ route('interlibrary.index') }}" class="nav-link {{ request()->routeIs('interlibrary.*') ? 'active' : '' }}">
                        Préstamos interbibliotecarios
                    </a>
                @endif

                @if ($navPermissions->contains('solicitar_libros'))
                    <a href="{{ route('book-submissions.index') }}" class="nav-link {{ request()->routeIs('book-submissions.index', 'book-submissions.create') ? 'active' : '' }}">
                        Mis solicitudes de libros
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_solicitudes_libros'))
                    <a href="{{ route('book-submissions.manage') }}" class="nav-link {{ request()->routeIs('book-submissions.manage') ? 'active' : '' }}">
                        Gestionar solicitudes de libros
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_roles'))
                    <a href="{{ route('roles.index') }}" class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                        Roles
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_permisos'))
                    <a href="{{ route('permissions.index') }}" class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                        Permisos
                    </a>
                @endif
            </nav>

            <div class="user-area">
                <span class="user-pill">{{ $authUser->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-logout">Cerrar sesión</button>
                </form>
            </div>
        @endif
    </div>
</header>

<main class="page-container">
    @yield('content')
</main>

@stack('scripts')
</body>
</html>
