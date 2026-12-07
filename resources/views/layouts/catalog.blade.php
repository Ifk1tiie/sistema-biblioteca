<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Biblioteca Digital') — Sistema de Biblioteca</title>

    <style>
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
            position: fixed;
            inset: 0 auto 0 0;
            width: 245px;
            height: 100vh;
            background: #561C24;
            border: 0;
            z-index: 50;
            overflow-y: auto;
        }

        .topbar-inner {
            height: 100%;
            max-width: none;
            margin: 0;
            padding: 26px 18px;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            gap: 24px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #E8D8C4;
            font-weight: 700;
            font-size: 1.08rem;
            padding: 4px 8px 22px;
            border-bottom: 1px solid rgba(232,216,196,.2);
        }

        .brand-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #C7B7A3;
            box-shadow: 0 0 12px rgba(199,183,163,.55);
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 7px;
        }

        .nav-link {
            text-decoration: none;
            color: #E8D8C4;
            font-size: .88rem;
            font-weight: 500;
            padding: 11px 13px;
            border-radius: 10px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #561C24;
            background: #C7B7A3;
        }

        .user-area {
            display: flex;
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid rgba(232,216,196,.2);
            align-items: stretch;
            flex-direction: column;
            gap: 10px;
        }

        .user-pill {
            font-size: .84rem;
            color: #E8D8C4;
            background: rgba(232,216,196,.12);
            padding: 8px 12px;
            border-radius: 9px;
        }

        .btn,
        .edit,
        .delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 9px;
            border: 0;
            background: #6D2932;
            color: #fffaf3;
            font-size: .88rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #561C24;
        }

        .btn-gray {
            background: #C7B7A3;
            color: #561C24;
        }

        .btn-gray:hover {
            background: #b9a58e;
        }

        .edit {
            background: #C7B7A3;
            color: #561C24;
        }

        .edit:hover {
            background: #b9a58e;
        }

        .delete {
            background: #8f3540;
        }

        .delete:hover {
            background: #6D2932;
        }

        .btn-logout {
            color: #E8D8C4;
            border: 1px solid rgba(232,216,196,.3);
            background: rgba(232,216,196,.1);
            padding: 7px 12px;
            border-radius: 9px;
            font-size: .84rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #6D2932;
        }

        .page-container {
            max-width: none;
            width: calc(100% - 245px);
            margin: 0 0 0 245px;
            padding: 34px clamp(18px, 3vw, 44px) 48px;
            flex: 1;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .9rem;
            color: #561C24;
        }

        th,
        td {
            padding: 11px 14px;
            text-align: left;
            border-bottom: 1px solid #ddcbbb;
        }

        th {
            background: #6D2932;
            color: #fffaf3;
            border-color: #6D2932;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        tr:hover td {
            background: #f7eee4;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        input,
        select,
        textarea {
            accent-color: #6D2932;
            background-color: #fffaf3;
            color: #561C24;
            border-color: #C7B7A3 !important;
            border-radius: 9px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 2px solid rgba(109,41,50,.2);
            border-color: #6D2932 !important;
        }

        [style*="background:#fff"],
        [style*="background: #fff"] {
            background: #fffaf3 !important;
            border-color: #ddcbbb !important;
        }

        [style*="color:#64748b"],
        [style*="color: #64748b"] {
            color: #76565a !important;
        }

        [style*="color:#1d4ed8"],
        [style*="color: #1d4ed8"],
        [style*="background:#059669"],
        [style*="background: #059669"] {
            color: #fffaf3 !important;
            background-color: #6D2932 !important;
        }

        .page-container h1,
        .page-container h2,
        .page-container h3 {
            color: #561C24;
        }

        .page-container p {
            color: #76565a;
        }

        /* Evita que los iconos SVG del paginador se muestren gigantes. */
        .page-container nav[role="navigation"] svg {
            width: 18px !important;
            height: 18px !important;
            max-width: 18px;
            max-height: 18px;
            display: inline-block;
            vertical-align: middle;
        }

        .page-container nav[role="navigation"] a,
        .page-container nav[role="navigation"] span {
            line-height: 1.4;
        }

        @media (max-width: 760px) {
            .topbar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .topbar-inner {
                height: auto;
                padding: 16px;
            }

            .nav-links {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .user-area {
                margin-top: 0;
            }

            .page-container {
                width: 100%;
                margin: 0;
                padding: 22px 14px 36px;
            }
        }

        .delete-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(35, 20, 20, .58);
        }

        .delete-modal-backdrop.is-open {
            display: flex;
        }

        .delete-modal {
            width: min(100%, 440px);
            padding: 26px;
            border-radius: 16px;
            background: #fffaf3;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }

        .delete-modal h2 {
            margin: 0 0 12px;
            color: #561C24;
            font-size: 1.25rem;
        }

        .delete-modal p {
            margin: 0;
            color: #76565a;
            line-height: 1.55;
        }

        .delete-modal-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        .delete-modal-cancel,
        .delete-modal-confirm {
            border: 0;
            border-radius: 9px;
            padding: 10px 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .delete-modal-cancel {
            background: #C7B7A3;
            color: #561C24;
        }

        .delete-modal-confirm {
            background: #b42332;
            color: white;
        }

        .delete-modal-confirm:hover {
            background: #8f1725;
        }

        @stack('styles')
    </style>
</head>

<body>
@php
    $authUser = auth()->user();
    $navPermissions = $authUser
        ? $authUser->roles()->with('permissions')->get()->pluck('permissions')->flatten()->pluck('name')->unique()
        : collect();
    $linkedStudent = $authUser?->student;
@endphp

<header class="topbar">
    <div class="topbar-inner">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-dot"></span>
            <span>Biblioteca Digital</span>
        </a>

        @auth
            <nav class="nav-links" aria-label="Navegación principal">

                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Panel
                </a>

                @if ($navPermissions->contains('ver_libros'))
                    <a href="{{ route('books.index') }}"
                       class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                        Catálogo
                    </a>
                @endif

                @if ($linkedStudent)
                    <a href="{{ route('student.reservations.index') }}"
                       class="nav-link {{ request()->routeIs('student.reservations.*') ? 'active' : '' }}">
                        Mis reservas
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_categorias'))
                    <a href="{{ route('categories.index') }}"
                       class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        Categorías
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_estudiantes'))
                    <a href="{{ route('students.index') }}"
                       class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        Estudiantes
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_docentes'))
                    <a href="{{ route('teachers.index') }}"
                       class="nav-link {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                        Docentes
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_reservas'))
                    <a href="{{ route('reservations.index') }}"
                       class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                        Reservas
                    </a>
                @endif

                <a href="{{ route('book-requests.index') }}"
                   class="nav-link {{ request()->routeIs('book-requests.*') ? 'active' : '' }}">
                    Solicitar libro
                </a>

                <a href="{{ route('interlibrary-loans.index') }}"
                   class="nav-link {{ request()->routeIs('interlibrary-loans.*') ? 'active' : '' }}">
                    Préstamos interbibliotecarios
                </a>

                @if ($navPermissions->contains('gestionar_prestamos_interbibliotecarios'))
                    <a href="{{ route('external-libraries.index') }}"
                       class="nav-link {{ request()->routeIs('external-libraries.*') ? 'active' : '' }}">
                        Bibliotecas externas
                    </a>
                @endif

                @if ($navPermissions->contains('ver_reportes'))
                    <a href="{{ route('reports.index') }}"
                       class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        Reportes
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_usuarios'))
                    <a href="{{ route('users.index') }}"
                       class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        Usuarios
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_roles'))
                    <a href="{{ route('roles.index') }}"
                       class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                        Roles
                    </a>
                @endif

                @if ($navPermissions->contains('gestionar_permisos'))
                    <a href="{{ route('permissions.index') }}"
                       class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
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

<div class="delete-modal-backdrop" id="deleteConfirmModal" aria-hidden="true">
    <section class="delete-modal" role="dialog" aria-modal="true" aria-labelledby="deleteConfirmTitle">
        <h2 id="deleteConfirmTitle">¿Confirmar eliminación?</h2>
        <p id="deleteConfirmMessage">¿Estás seguro de que deseas eliminar este registro?</p>

        <div class="delete-modal-actions">
            <button type="button" class="delete-modal-cancel" id="cancelDelete">
                Cancelar
            </button>

            <button type="button" class="delete-modal-confirm" id="confirmDelete">
                Sí, eliminar
            </button>
        </div>
    </section>
</div>

<main class="page-container">
    @yield('content')
</main>

@stack('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deleteConfirmModal');
    const title = document.getElementById('deleteConfirmTitle');
    const message = document.getElementById('deleteConfirmMessage');
    const cancel = document.getElementById('cancelDelete');
    const confirm = document.getElementById('confirmDelete');
    let pendingForm = null;

    function isDeleteForm(form) {
        if (!form) return false;

        const override = form.querySelector('input[name="_method"]');

        return (override ? override.value : form.method).toUpperCase() === 'DELETE';
    }

    function openModal(form, button) {
        if (pendingForm === form) return;

        pendingForm = form;

        const row = form.closest('tr');
        const itemName = row ? (row.cells[1]?.innerText || '').trim() : '';
        const pageTitle = document.querySelector('.page-container h1')?.innerText.trim().toLowerCase() || '';

        const singular = ({
            'estudiantes': 'estudiante',
            'docentes': 'docente',
            'libros': 'libro',
            'categorías': 'categoría',
            'categorias': 'categoría',
            'roles': 'rol',
            'administración de roles': 'rol',
            'administracion de roles': 'rol',
            'permisos': 'permiso',
            'usuarios': 'usuario',
            'reservas': 'reserva'
        })[pageTitle] || 'registro';

        title.textContent = button?.dataset.confirmTitle || ('¿Eliminar ' + singular + '?');

        message.textContent = button?.dataset.confirmMessage ||
            ('¿Estás seguro de que deseas eliminar' + (itemName ? ' a ' + itemName : ' este registro') + '?');

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        cancel.focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        pendingForm = null;
    }

    document.addEventListener('click', function (event) {
        const button = event.target.closest('button[type="submit"], input[type="submit"]');
        const form = button?.form;

        if (!isDeleteForm(form)) return;

        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();

        openModal(form, button);
    }, true);

    document.addEventListener('submit', function (event) {
        if (!isDeleteForm(event.target)) return;

        event.preventDefault();
        event.stopPropagation();
        event.stopImmediatePropagation();

        openModal(event.target, event.submitter);
    }, true);

    cancel.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });

    confirm.addEventListener('click', function () {
        if (!pendingForm) return;

        const form = pendingForm;

        closeModal();

        HTMLFormElement.prototype.submit.call(form);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
});
</script>

</body>
</html>
