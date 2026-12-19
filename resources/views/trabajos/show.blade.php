@extends('layouts.app')

@section('title', $trabajo->titulo . ' · SkillSync')

@section('crumb', 'Postulaciones / Ver')

@section('content')
    @php
        $claseEstado = fn (?string $nombre) => match ($nombre) {
            'No interesado', 'No asistió', 'No aprobado', 'No respondio' => 'status-rojo',
            'Reunión confirmada' => 'status-amarillo',
            'Aprobado' => 'status-verde',
            default => 'status-azul',
        };
    @endphp

    <div class="page-heading">
        <div>
            <p class="trabajos-eyebrow">{{ $trabajo->codigo }} · {{ $trabajo->nombre_area ?: 'Sin área' }}</p>
            <h1>{{ $trabajo->titulo }}</h1>
        </div>
        <span class="status-badge {{ $trabajo->estado === 'closed' ? 'status-rojo' : ($trabajo->estado === 'draft' ? 'status-amarillo' : 'status-verde') }}">{{ $trabajo->estado_label }}</span>
    </div>

    <section id="candidatos" class="trabajos-candidatos">

        <form class="toolbar" id="filterForm" method="GET" action="{{ route('trabajos.show', $trabajo->id) }}">
            <div class="search-fields">
                <label>
                    <span>Nombres y apellidos</span>
                    <input id="filterNombre" name="nombre" type="search" value="{{ $nombre }}"
                           placeholder="Buscar por nombre o apellido" aria-label="Buscar por nombres y apellidos">
                </label>
                <label>
                    <span>Etapa</span>
                    <select id="filterEstado" name="estado" aria-label="Filtrar por estado">
                        <option value="">Todos las etapas</option>
                        @foreach ($estados as $nombre_estado)
                            <option value="{{ $nombre_estado }}" {{ $estado === $nombre_estado ? 'selected' : '' }}>{{ $nombre_estado }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="secondary-btn" type="submit">Filtrar</button>
                <a class="secondary-btn" href="{{ route('trabajos.show', $trabajo->id) }}">Limpiar</a>
            </div>
        </form>

        <section class="table-card trabajos-card">
            <div class="table-scroll">
                <table class="data-table trabajos-candidatos-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre del candidato</th>
                            <th>Fecha de postulación</th>
                            <th>Telefono1</th>
                            <th>Telefono2</th>
                            <th>Especialidad</th>
                            <th>Enlace CV</th>
                            <th>Etapa</th>
                            <th class="trabajos-action-head">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($candidatos as $candidato)
                            @php
                                $ultimoSeguimiento = $ultimosSeguimientos->get($candidato->aplicacion_id);
                                $nombreEstado = $ultimoSeguimiento ? $estados->get($ultimoSeguimiento->id_etapa_seguimiento) : null;
                            @endphp
                            <tr>
                                <td><span class="trabajos-code">{{ $candidato->codigo }}</span></td>
                                <td class="strong">
                                    {{ $candidato->nombres }} {{ $candidato->apellidos }}
                                    @if ($candidato->correo)
                                        <span class="trabajos-subtitulo">{{ $candidato->correo }}</span>
                                    @endif
                                </td>
                                <td>{{ $candidato->fecha_postulacion ? \Illuminate\Support\Carbon::parse($candidato->fecha_postulacion)->format('d M, y') : '—' }}</td>
                                <td>{{ $candidato->telefono ?: '—' }}</td>
                                <td>{{ $candidato->telefono2 ?: '—' }}</td>
                                <td>{{ $candidato->nombre_especialidad ?: '—' }}</td>
                                <td>
                                    @if ($candidato->url_cv)
                                        @if (str_starts_with($candidato->url_cv, 'cvs/'))
                                            <a class="cv-link" href="{{ \Illuminate\Support\Facades\Storage::url($candidato->url_cv) }}" target="_blank" rel="noopener">Ver CV</a>
                                        @elseif (str_starts_with($candidato->url_cv, 'http'))
                                            <a class="cv-link" href="{{ $candidato->url_cv }}" target="_blank" rel="noopener">Ver CV</a>
                                        @else
                                            <span class="cv-text" title="{{ $candidato->url_cv }}">{{ \Illuminate\Support\Str::limit($candidato->url_cv, 26) }}</span>
                                        @endif
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                                <td class="row-status">
                                    @if ($nombreEstado)
                                        <span class="status-badge {{ $claseEstado($nombreEstado) }}">{{ $nombreEstado }}</span>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                                <td class="row-actions">
                                    @php
                                        $ruta_entrevista = $ultimoSeguimiento
                                            ? route('interviews.index', $candidato->aplicacion_id)
                                            : route('interviews.create', $candidato->aplicacion_id);
                                    @endphp
                                    <a class="interview-icon-btn" href="{{ $ruta_entrevista }}"
                                       title="{{ $ultimoSeguimiento ? 'Editar entrevista' : 'Programar entrevista' }}"
                                       aria-label="{{ $ultimoSeguimiento ? 'Editar entrevista' : 'Programar entrevista' }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                                            <path d="M16 3v4M8 3v4M3 11h18"/>
                                            <circle cx="16" cy="16" r="2.5"/>
                                            <path d="M16 14.5V16l1 .8"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('trabajos.candidatos.destroy', [$trabajo->id, $candidato->id_candidato]) }}" method="POST" class="delete-postulacion-form" onsubmit="return confirm('¿Eliminar la postulación de este candidato?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="delete-icon-btn" type="submit" title="Eliminar postulación" aria-label="Eliminar postulación">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty-row">No hay candidatos que apliquen a esta postulación.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="pagination-wrapper">
            <span class="pagination-info">
                Mostrando {{ $candidatos->firstItem() ?? 0 }} - {{ $candidatos->lastItem() ?? 0 }} de {{ $candidatos->total() }} candidatos
            </span>
            {{ $candidatos->withQueryString()->links('pagination::default') }}
        </div>
    </section>

    <div class="form-actions trabajos-detalle-actions">
        <a class="secondary-btn" href="{{ route('trabajos.index') }}">Volver a postulaciones</a>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('filterForm');
            const etapa = document.getElementById('filterEstado');

            if (form && etapa) {
                etapa.addEventListener('change', () => {
                    form.requestSubmit();
                });
            }
        })();
    </script>
@endpush
