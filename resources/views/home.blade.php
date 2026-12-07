@extends('layouts.catalog')
@section('title', 'Inicio')
@section('body-class', 'public-home')

@push('styles')
<style>
    .public-home .topbar { position: static; width: 100%; max-height: none; }
    .public-home .topbar-inner { min-height: 0; max-width: 1120px; margin: 0 auto; padding: 18px clamp(18px, 5vw, 46px); }
    .public-home .brand { border: 0; padding: 0; }
    .public-home .page-container { width: 100%; max-width: 1120px; margin: 0 auto; padding: 0 clamp(18px, 5vw, 46px) 44px; }
    .home-hero { padding: clamp(42px, 8vw, 94px) 0 clamp(28px, 5vw, 56px); border-bottom: 1px solid var(--border); }
    .home-hero h1 { margin: 0 0 18px; font: 700 clamp(2.6rem, 8vw, 5rem)/1.02 Georgia, serif; }
    .home-hero p { max-width: 62ch; margin: 0 0 22px; font-size: clamp(1rem, 2vw, 1.2rem); }
    .home-section { padding-top: 25px; }
    .home-section h2 { margin: 0 0 12px; font: 700 clamp(1.4rem, 3vw, 1.8rem)/1.2 Georgia, serif; }
    .home-grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 235px), 1fr)); }
    .home-card { background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 18px; }
    .home-card h3 { margin: 0 0 8px; font-size: 1rem; }
    .home-card p { margin: 0; }
    .home-section a:not(.btn) { color: var(--primary-hover); overflow-wrap: anywhere; }
</style>
@endpush

@section('content')
<section class="home-hero">
    <h1>Biblioteca Digital</h1>
    <p>Consulta el catálogo y la disponibilidad de ejemplares. Con una cuenta habilitada puedes reservar libros, seguir tus préstamos y solicitar títulos para apoyar tus estudios o tu labor docente.</p>
    <div class="toolbar">
        @auth
            <a class="btn" href="{{ route('dashboard') }}">Ir al panel</a>
        @else
            <a class="btn" href="{{ route('login') }}">Iniciar sesión</a>
            <a class="btn btn-gray" href="{{ route('register') }}">Registrarse</a>
        @endauth
    </div>
</section>

<section class="home-section" aria-labelledby="beneficios">
    <h2 id="beneficios">Por qué importan las bibliotecas digitales</h2>
    <div class="home-grid">
        <article class="home-card">
            <h3>Información más fácil de encontrar</h3>
            <p>Un catálogo en línea permite buscar por título, autor o tema y preparar una consulta antes de ir a la biblioteca.</p>
        </article>
        <article class="home-card">
            <h3>Mejor acceso para la comunidad</h3>
            <p>Consultar la disponibilidad y gestionar reservas a distancia ayuda a estudiantes y docentes a organizar su tiempo.</p>
        </article>
        <article class="home-card">
            <h3>Una colección que responde a sus lectores</h3>
            <p>Las solicitudes de nuevos títulos y el historial de préstamos ayudan a identificar qué materiales hacen falta.</p>
        </article>
    </div>
</section>

<section class="home-section" aria-labelledby="tecnologia">
    <h2 id="tecnologia">Tecnologías del proyecto</h2>
    <p>PHP y Laravel para la aplicación, SQLite para la base de datos, Blade con HTML, CSS y JavaScript para la interfaz, GD para las miniaturas y PhpSpreadsheet para los archivos Excel. Composer gestiona las dependencias de PHP.</p>
</section>

<div class="home-grid">
    <section class="home-section" aria-labelledby="contacto">
        <h2 id="contacto">Contacto de demostración</h2>
        <p><a href="mailto:biblioteca@example.org">biblioteca@example.org</a> · Dirección de ejemplo para la presentación académica.</p>
    </section>
    <section class="home-section" aria-labelledby="equipo">
        <h2 id="equipo">Integrantes</h2>
        <ul>
            <li>Nohelis Castro</li>
            <li>Ambar Greco</li>
            <li>Hanna Licona</li>
            <li>Adriana Mendoza</li>
        </ul>
    </section>
</div>
@endsection
