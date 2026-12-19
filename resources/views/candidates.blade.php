@extends('layouts.app')

@section('title', 'Candidatos · SkillSync')

@section('content')
    @php
        $etiquetaEstado = [
            'registrado' => 'Registrado',
            'en_revision' => 'En revisión',
            'entrevistado' => 'Entrevistado',
            'contratado' => 'Contratado',
            'aprobado' => 'Aprobado',
            'Aprobado' => 'Aprobado',
            'rechazado' => 'Rechazado',
        ];
        $claseEstado = fn (?string $estado) => match ($estado) {
            'rechazado' => 'status-rojo',
            'en_revision', 'entrevistado' => 'status-amarillo',
            'contratado', 'aprobado', 'Aprobado' => 'status-verde',
            default => 'status-azul',
        };
    @endphp

    <div class="page-heading">
        <h1>Candidatos</h1>
        <span class="count">{{ $candidatos->total() }} candidatos registrados</span>
    </div>

    <form class="toolbar" id="filterForm" method="GET" action="{{ route('candidates') }}">
        <div class="search-fields">
            <label>
                <span>Nombres y apellidos</span>
                <input id="filterNombre" name="nombre" type="search" value="{{ request('nombre') }}"
                       placeholder="Buscar por nombre o apellido" aria-label="Buscar por nombres y apellidos">
            </label>
            <label>
                <span>Área</span>
                <select id="filterArea" name="area" aria-label="Filtrar por área">
                    <option value="">Todas las áreas</option>
                    @foreach ($areas as $id => $nombre)
                        <option value="{{ $id }}" {{ $filtroArea == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Especialidad</span>
                <select id="filterEspecialidad" name="especialidad" aria-label="Filtrar por especialidad">
                    <option value="">Todas las especialidades</option>
                    @foreach ($especialidades as $id => $esp)
                        <option value="{{ $id }}" {{ $filtroEspecialidad == $id ? 'selected' : '' }}>{{ $esp->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Estado</span>
                <select id="filterEstado" name="estado" aria-label="Filtrar por estado">
                    <option value="">Todos los estados</option>
                    <option value="registrado" {{ $filtroEstado === 'registrado' ? 'selected' : '' }}>Registrado</option>
                    <option value="aprobado" {{ $filtroEstado === 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                    <option value="rechazado" {{ $filtroEstado === 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                </select>
            </label>
        </div>

        <div class="toolbar-right">
            <button type="button" class="primary-btn" id="openTrabajoSelectionModal" style="cursor: pointer; display: none;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Agregar a postulación
            </button>            
            <a class="primary-btn" href="{{ route('candidates.create') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Nuevo candidato
            </a>
            <button class="secondary-btn" id="clearFilters" type="button">Limpiar</button>
        </div>
    </form>

    <section class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 40px;"><input type="checkbox" id="selectAll" title="Seleccionar todos"></th>
                        <th>Código</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Teléfono 1</th>
                        <th>Teléfono 2</th>
                        <th>Área</th>
                        <th>Especialidad</th>
                        <th>Enlace CV</th>
                        <th>Estado</th>
                        <th class="actions-head">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidatos as $candidato)
                        <tr class="candidate-row" data-candidato-id="{{ $candidato->id }}">
                            <td style="text-align: center;"><input type="checkbox" class="candidato-checkbox" value="{{ $candidato->id }}"></td>
                            <td><span class="code">{{ $candidato->codigo }}</span></td>
                            <td class="strong">{{ $candidato->nombres }}</td>
                            <td>{{ $candidato->apellidos }}</td>
                            <td>{{ $candidato->telefono ?: '—' }}</td>
                            <td class="muted">{{ $candidato->telefono2 ?: '—' }}</td>
                            <td>{{ $candidato->nombre_area ?: '—' }}</td>
                            <td>{{ $candidato->nombre_especialidad ?: '—' }}</td>
                            <td>
                                @if ($candidato->url_cv && str_starts_with($candidato->url_cv, 'cvs/'))
                                    <a class="cv-link" href="{{ \Illuminate\Support\Facades\Storage::url($candidato->url_cv) }}" target="_blank" rel="noopener">Ver CV</a>
                                @elseif ($candidato->url_cv && str_starts_with($candidato->url_cv, 'http'))
                                    <a class="cv-link" href="{{ $candidato->url_cv }}" target="_blank" rel="noopener">Ver CV</a>
                                @elseif ($candidato->url_cv)
                                    <span class="cv-text" title="{{ $candidato->url_cv }}">{{ \Illuminate\Support\Str::limit($candidato->url_cv, 26) }}</span>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                            <td class="row-status">
                                @php
                                    $estadoCandidato = $candidato->estado ?? null;
                                    $nombreEstado = $estadoCandidato ? ($etiquetaEstado[$estadoCandidato] ?? ucfirst(str_replace('_', ' ', $estadoCandidato))) : null;
                                @endphp
                                @if ($nombreEstado)
                                    <span class="status-badge {{ $claseEstado($estadoCandidato) }}">{{ $nombreEstado }}</span>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>

                            <td class="row-actions">
                                <a class="edit-btn icon-only" href="{{ route('candidates.edit', $candidato->id) }}"
                                   title="Editar candidato" aria-label="Editar candidato">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('candidates.destroy', $candidato->id) }}" method="POST" class="delete-candidate-form" onsubmit="return confirm('¿Eliminar este candidato?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-icon-btn" type="submit" title="Eliminar candidato (deshabilitado)" aria-label="Eliminar candidato (deshabilitado)" disabled>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="empty-row">No hay candidatos registrados.</td>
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

    <!-- Modal Step 1: Seleccionar Postulación -->
    <div id="trabajoSelectionModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; flex-direction: column;">
        <div style="background: white; border-radius: 8px; padding: 30px; width: 90%; max-width: 500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h2 style="margin: 0 0 20px 0; font-size: 20px; font-weight: 600;">Selecciona una postulación</h2>

            <p style="margin: -10px 0 20px 0; color: #666; font-size: 14px;">
                Se asignarán <strong id="candidatosSeleccionadosInfo">0</strong> candidato(s) seleccionado(s).
            </p>
            
            <div style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; border-radius: 4px;">
                @forelse ($trabajos as $id => $titulo)
                    <button type="button" class="select-trabajo-btn" data-trabajo-id="{{ $id }}" style="width: 100%; padding: 15px; border: none; border-bottom: 1px solid #eee; text-align: left; cursor: pointer; background: white; font-size: 14px; transition: background 0.2s;">
                        <strong>{{ $titulo }}</strong>
                    </button>
                @empty
                    <div style="padding: 20px; text-align: center; color: #999;">
                        No hay postulaciones disponibles
                    </div>
                @endforelse
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px; justify-content: flex-end;">
                <button type="button" id="closeTrabajoModal" class="secondary-btn" style="cursor: pointer;">Cancelar</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const filterForm = document.getElementById('filterForm');
        const nombreFilter = document.getElementById('filterNombre');
        const areaFilter = document.getElementById('filterArea');
        const especialidadFilter = document.getElementById('filterEspecialidad');
        const estadoFilter = document.getElementById('filterEstado');
        const clearFilters = document.getElementById('clearFilters');

        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.candidato-checkbox');
        const openTrabajoSelectionModal = document.getElementById('openTrabajoSelectionModal');
        const trabajoSelectionModal = document.getElementById('trabajoSelectionModal');
        const closeTrabajoModal = document.getElementById('closeTrabajoModal');
        const selectTrabajoBtns = document.querySelectorAll('.select-trabajo-btn');

        let temporizador;

        nombreFilter.addEventListener('input', () => {
            clearTimeout(temporizador);
            temporizador = setTimeout(() => {
                sessionStorage.setItem('focoFiltro', 'nombre');
                filterForm.requestSubmit();
            }, 450);
        });

        areaFilter.addEventListener('change', () => filterForm.requestSubmit());
        especialidadFilter.addEventListener('change', () => filterForm.requestSubmit());
        estadoFilter.addEventListener('change', () => filterForm.requestSubmit());

        clearFilters.addEventListener('click', () => {
            clearTimeout(temporizador);
            nombreFilter.value = '';
            areaFilter.value = '';
            especialidadFilter.value = '';
            estadoFilter.value = '';
            filterForm.requestSubmit();
        });

        if (sessionStorage.getItem('focoFiltro') === 'nombre') {
            sessionStorage.removeItem('focoFiltro');
            nombreFilter.focus();
            nombreFilter.setSelectionRange(nombreFilter.value.length, nombreFilter.value.length);
        }

        // Checkbox logic: mostrar "Agregar a postulación" solo si hay al menos uno seleccionado
        function updateBulkActionsBar() {
            const selected = document.querySelectorAll('.candidato-checkbox:checked').length;
            openTrabajoSelectionModal.style.display = selected > 0 ? 'inline-flex' : 'none';
            selectAll.checked = selected === checkboxes.length && selected > 0;
        }

        selectAll.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateBulkActionsBar();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkActionsBar);
        });

        // Estado inicial (sin selección -> botón oculto)
        updateBulkActionsBar();

        // Abrir modal: mostrar cuántos candidatos se asignarán
        openTrabajoSelectionModal.addEventListener('click', () => {
            const total = document.querySelectorAll('.candidato-checkbox:checked').length;
            document.getElementById('candidatosSeleccionadosInfo').textContent = total;
            trabajoSelectionModal.style.display = 'flex';
        });

        closeTrabajoModal.addEventListener('click', () => {
            trabajoSelectionModal.style.display = 'none';
        });

        trabajoSelectionModal.addEventListener('click', (e) => {
            if (e.target === trabajoSelectionModal) {
                trabajoSelectionModal.style.display = 'none';
            }
        });

        // Enviar los candidatos ya marcados a la postulación elegida
        function asignarCandidatos(trabajoId) {
            const seleccionados = Array.from(document.querySelectorAll('.candidato-checkbox:checked')).map(cb => cb.value);

            if (seleccionados.length === 0) {
                alert('Selecciona al menos un candidato');
                return;
            }

            if (!trabajoId) {
                alert('No se seleccionó postulación');
                return;
            }

            trabajoSelectionModal.style.display = 'none';

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("candidates.bulk-add-to-trabajo") }}';

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;
            form.appendChild(tokenInput);

            const trabajoInput = document.createElement('input');
            trabajoInput.type = 'hidden';
            trabajoInput.name = 'trabajo';
            trabajoInput.value = trabajoId;
            form.appendChild(trabajoInput);

            seleccionados.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'candidatos[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }

        // Al hacer click en una postulación: asignar directamente los candidatos marcados
        selectTrabajoBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                asignarCandidatos(btn.getAttribute('data-trabajo-id'));
            });

            // Efecto hover
            btn.addEventListener('mouseover', () => {
                btn.style.background = '#f0f4ff';
            });

            btn.addEventListener('mouseout', () => {
                btn.style.background = 'white';
            });
        });
    </script>
@endpush
