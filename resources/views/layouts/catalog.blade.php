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
    </style>
    @stack('styles')
</head>
<body>
@php
    $authUser = auth()->user();
    $navPermissions = $authUser
        ? $authUser->roles()->with('permissions')->get()->pluck('permissions')->flatten()->pluck('name')->unique()
        : collect();
@endphp

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-dot"></span>
            <span>Biblioteca Digital</span>
        </a>

        @auth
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

                @if ($navPermissions->contains('gestionar_estudiantes'))
                    <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">Estudiantes</a>
                @endif
                @if ($navPermissions->contains('gestionar_docentes'))
                    <a href="{{ route('teachers.index') }}" class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">Docentes</a>
                @endif
                @if ($navPermissions->contains('gestionar_reservas'))
                    <a href="{{ route('reservations.index') }}" class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}">Reservas</a>
                @endif
                <a href="{{ route('book-requests.index') }}" class="nav-link {{ request()->routeIs('book-requests.*') ? 'active' : '' }}">Solicitar libro</a>
                @if ($navPermissions->contains('ver_reportes'))
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">Reportes</a>
                @endif

                @if ($navPermissions->contains('gestionar_usuarios'))
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        Usuarios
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
        @endauth
    </div>
</header>

<main class="page-container">
    @yield('content')
</main>

@stack('scripts')
</body>
</html>