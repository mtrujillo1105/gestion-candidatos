<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Candidatos · SkillSync')</title>
    <link rel="stylesheet" href="{{ asset('css/candidates.css') }}">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.10/index.global.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.10/index.global.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.10/index.global.min.js'></script>
    <style>
        .fc { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif; }
        .fc .fc-button-primary { background-color: #3b82f6; border-color: #3b82f6; }
        .fc .fc-button-primary:hover { background-color: #2563eb; }
        .fc .fc-button-primary:not(:disabled).fc-button-active { background-color: #1d4ed8; }
        .fc-event { background-color: #3b82f6 !important; border-color: #3b82f6 !important; }
        .fc-event-title { font-weight: 600; }
    </style>
</head>
<body>
<div class="app-shell">

    {{-- Top bar --}}
    <header class="topbar">
        <div class="brand">SkillSync<span>.</span></div>
        <div class="breadcrumb">Home <i>/</i> <strong>@yield('crumb', 'Candidatos')</strong></div>
        <label class="topbar-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
            </svg>
            <input type="search" placeholder="Search..." aria-label="Search">
        </label>
    </header>

    {{-- Sidebar --}}
    <aside class="sidebar">
        <p class="nav-label">MAIN MENU</p>

        <a class="nav-item" href="#">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>
            Dashboard
        </a>

        <a class="nav-item {{ (request()->routeIs('candidates*') && ($menuContext ?? null) !== 'trabajos') ? 'active' : '' }}" href="{{ route('candidates') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="8" r="4"/><path d="M2 21v-2a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v2"/>
                <path d="M17 4.5a4 4 0 0 1 0 7.5M19 14a5 5 0 0 1 3 5v2"/>
            </svg>
            Candidatos
        </a>

        <a class="nav-item {{ request()->routeIs('trabajos*') || ($menuContext ?? null) === 'trabajos' ? 'active' : '' }}" href="{{ route('trabajos.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="7" width="18" height="14" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 12h18"/>
            </svg>
            Postulaciones
        </a>

        <a class="nav-item {{ request()->routeIs('calendar') ? 'active' : '' }}" href="{{ route('calendar') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/>
            </svg>
            Calendario
        </a>

        <a class="nav-item" href="#">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="8" cy="9" r="3"/><circle cx="17" cy="9" r="2.5"/>
                <path d="M2 20v-1.5A4.5 4.5 0 0 1 6.5 14h3A4.5 4.5 0 0 1 14 18.5V20M15 14h2a4 4 0 0 1 4 4v2"/>
            </svg>
            Groups
        </a>

        <p class="nav-label manage">MANAGE</p>

        <a class="nav-item" href="#">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06-2.1 2.1-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1.03 1.55V21h-3v-.11A1.7 1.7 0 0 0 10.7 19.3a1.7 1.7 0 0 0-1.87.34l-.06.06-2.1-2.1.06-.06A1.7 1.7 0 0 0 7 15a1.7 1.7 0 0 0-1.55-1.03H5v-3h.45A1.7 1.7 0 0 0 7 9.94a1.7 1.7 0 0 0-.34-1.87l-.06-.06 2.1-2.1.06.06A1.7 1.7 0 0 0 10.63 6a1.7 1.7 0 0 0 1.03-1.55V4.4h3v.05A1.7 1.7 0 0 0 15.7 6a1.7 1.7 0 0 0 1.87-.34l.06-.06 2.1 2.1-.06.06A1.7 1.7 0 0 0 19.34 9.6 1.7 1.7 0 0 0 20.9 10.6H21v3h-.1a1.7 1.7 0 0 0-1.5 1.4Z"/>
            </svg>
            Settings
        </a>

        @auth
        <div class="profile">
            <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}{{ mb_strtoupper(mb_substr(strstr(auth()->user()->name, ' ') ?: '', 1, 1)) }}</div>
            <div>
                <div class="profile-name">{{ auth()->user()->name }}</div>
                <div class="profile-mail">{{ auth()->user()->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:10px 10px 0;">
            @csrf
            <button type="submit" class="nav-item" style="width:100%;border:0;background:none;text-align:left;cursor:pointer;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                </svg>
                Cerrar sesión
            </button>
        </form>
        @endauth
    </aside>

    {{-- Content --}}
    <main class="main">
        @yield('content')
    </main>
</div>

@if (session('success'))
    <div class="flash-success">{{ session('success') }}</div>
@endif

@stack('scripts')
</body>
</html>
