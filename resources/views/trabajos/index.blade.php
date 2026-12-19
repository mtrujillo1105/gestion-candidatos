@extends('layouts.app')

@section('title', 'Postulaciones · SkillSync')

@section('crumb', 'Postulaciones')

@section('content')
    <div class="page-heading trabajos-heading">
        <div>
            <h1>Postulaciones</h1>
        </div>
        <span class="count">{{ $trabajos->total() }} postulaciones</span>
    </div>

    <form class="toolbar trabajos-toolbar" id="trabajosFilter" method="GET" action="{{ route('trabajos.index') }}">
        <div class="search-fields">
            <label>
                Buscar postulación
                <input id="buscarTrabajo" type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por título...">
            </label>
            <label>
                Estado
                <select id="estadoTrabajo" name="estado">
                    <option value="">Todos</option>
                    @foreach ($estados as $clave => $nombre)
                        <option value="{{ $clave }}" {{ $estadoFiltro === $clave ? 'selected' : '' }}>{{ $nombre }}</option>
                    @endforeach
                </select>
            </label>
            <button class="secondary-btn" id="limpiarTrabajos" type="button">Limpiar</button>
        </div>

        <div class="toolbar-right">
            <a class="primary-btn" href="{{ route('trabajos.create') }}">Crear postulación</a>
        </div>
    </form>

    <section class="table-card trabajos-card">
        <div class="table-scroll">
            <table class="data-table trabajos-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Puesto</th>
                        <th>Área</th>
                        <th>Cierre</th>
                        <th>Postulantes</th>
                        <th>Estado</th>
                        <th class="trabajos-action-head">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($trabajos as $trabajo)
                        <tr class="trabajos-row">
                            <td><span class="trabajos-code">{{ $trabajo->codigo }}</span></td>
                            <td class="strong">{{ $trabajo->titulo }}</td>
                            <td>{{ $trabajo->nombre_area ?: '—' }}</td>
                            <td class="trabajos-deadline">
                                {{ $trabajo->fecha_cierre ? \Illuminate\Support\Carbon::parse($trabajo->fecha_cierre)->format('d M, y') : '—' }}
                            </td>
                            <td class="trabajos-applicants">{{ $trabajo->postulantes }}</td>
                            <td>
                                @php
                                    $claseEstado = match ($trabajo->estado) {
                                        'closed' => 'status-rojo',
                                        'draft' => 'status-amarillo',
                                        default => 'status-verde',
                                    };
                                @endphp
                                <span class="status-badge {{ $claseEstado }}">{{ $trabajo->estado_label }}</span>
                            </td>
                            <td class="trabajos-actions">
                                <a class="edit-btn" href="{{ route('trabajos.show', $trabajo->id) }}" title="Ver postulación" aria-label="Ver postulación">Ver</a>
                                <a class="edit-btn" href="{{ route('trabajos.edit', $trabajo->id) }}" title="Editar postulación" aria-label="Editar postulación">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-row">No hay postulaciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="pagination-wrapper">
        <span class="pagination-info">
            Mostrando {{ $trabajos->firstItem() ?? 0 }} - {{ $trabajos->lastItem() ?? 0 }} de {{ $trabajos->total() }} postulaciones
        </span>
        {{ $trabajos->withQueryString()->links('pagination::default') }}
    </div>
@endsection

@push('scripts')
    <script>
        const trabajosForm = document.getElementById('trabajosFilter');
        const buscarTrabajo = document.getElementById('buscarTrabajo');
        const estadoTrabajo = document.getElementById('estadoTrabajo');

        let temporizadorTrabajos;

        buscarTrabajo.addEventListener('input', () => {
            clearTimeout(temporizadorTrabajos);
            temporizadorTrabajos = setTimeout(() => trabajosForm.requestSubmit(), 450);
        });

        estadoTrabajo.addEventListener('change', () => trabajosForm.requestSubmit());

        document.getElementById('limpiarTrabajos').addEventListener('click', () => {
            clearTimeout(temporizadorTrabajos);
            buscarTrabajo.value = '';
            estadoTrabajo.value = '';
            trabajosForm.requestSubmit();
        });
    </script>
@endpush
