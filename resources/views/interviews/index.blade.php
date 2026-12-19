@extends('layouts.app')

@section('title', 'Entrevistas · SkillSync')

@section('content')
    @php
        $claseEstado = fn (?string $nombre) => match ($nombre) {
            'No interesado', 'No asistió', 'No aprobado', 'No respondio' => 'status-rojo',
            'Reunión confirmada' => 'status-amarillo',
            'Aprobado' => 'status-verde',
            default => 'status-azul',
        };
    @endphp

    <div class="page-heading schedules-heading">
        <div>
            <div class="crumbs"><a href="{{ route('candidates') }}">Candidatos</a> <i>/</i> {{ $candidato->nombres }} {{ $candidato->apellidos }}</div>
            <h1>Entrevistas</h1>
        </div>
        <span class="count">{{ $entrevistas->count() }} {{ $entrevistas->count() === 1 ? 'entrevista' : 'entrevistas' }}</span>
    </div>

    <section class="schedule-profile">
        <div class="avatar initials">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($candidato->nombres, 0, 1) . \Illuminate\Support\Str::substr($candidato->apellidos, 0, 1)) }}</div>
        <div class="schedule-profile-info">
            <div class="strong">{{ $candidato->nombres }} {{ $candidato->apellidos }}</div>
            <div class="muted">{{ $candidato->codigo }} · {{ $candidato->correo }}</div>
        </div>
    </section>

    <div class="toolbar schedule-toolbar">
        <button class="primary-btn" id="toggleAddSchedule" type="button" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Agregar entrevista
        </button>
        <a class="secondary-btn" href="{{ route('trabajos.show', $idTrabajo) }}">Volver a la postulación</a>
    </div>

    <section class="add-schedule" id="addSchedule" @if (! $errors->any()) hidden @endif>
        <div class="add-schedule-head">
            <h2>Agregar entrevista</h2>
            <p class="muted">Programa una nueva entrevista y quedará en la lista de entrevistas de este candidato.</p>
        </div>

        @include('interviews._form', [
            'aplicacion' => $aplicacion,
            'candidato' => $candidato,
            'seguimiento' => null,
            'action' => route('interviews.store', $aplicacion->id),
            'method' => null,
            'submitLabel' => 'Programar entrevista',
        ])
    </section>

    <section class="timeline-card" id="scheduleList" @if ($errors->any()) hidden @endif>
        <div class="timeline-head">
            <h2>Lista de entrevistas</h2>
            <span class="muted">Entrevistas del candidato</span>
        </div>

        @forelse ($entrevistas->groupBy(fn ($entrevista) => $entrevista->fecha_programada
            ? \Illuminate\Support\Carbon::parse($entrevista->fecha_programada)->format('d/m/Y')
            : 'Sin fecha') as $fecha => $items)
            <div class="timeline-group">
                <div class="timeline-date">{{ $fecha }}</div>

                @foreach ($items as $entrevista)
                    <article class="timeline-item">
                        <div class="timeline-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>
                            </svg>
                        </div>

                        <div class="timeline-body">
                            <div class="timeline-title-row">
                                <h3>{{ $entrevista->asunto }}</h3>
                                @php $nombreEstado = $estados->get($entrevista->id_etapa_seguimiento); @endphp
                                <span class="status-badge {{ $claseEstado($nombreEstado) }}">{{ $nombreEstado ?? '—' }}</span>
                            </div>
                            <div class="timeline-meta">
                                @if ($entrevista->fecha_programada)
                                    {{ \Illuminate\Support\Carbon::parse($entrevista->fecha_programada)->format('d/m/Y H:i') }}
                                @endif
                                @if ($entrevista->proximo_contacto)
                                    · Próximo contacto: {{ \Illuminate\Support\Carbon::parse($entrevista->proximo_contacto)->format('d/m/Y H:i') }}
                                @endif
                            </div>
                            @if ($entrevista->descripcion)
                                <p>{{ $entrevista->descripcion }}</p>
                            @endif
                        </div>

                        <a class="edit-btn" href="{{ route('interviews.edit', [$aplicacion->id, $entrevista->id]) }}">Editar</a>
                    </article>
                @endforeach
            </div>
        @empty
            <div class="timeline-empty">
                No hay entrevistas programadas. Presiona <strong>Agregar entrevista</strong> para programar la primera.
            </div>
        @endforelse
    </section>
@endsection

@push('scripts')
    <script>
        const toggle = document.getElementById('toggleAddSchedule');
        const panel = document.getElementById('addSchedule');
        const list = document.getElementById('scheduleList');

        toggle.addEventListener('click', () => {
            const abriendo = panel.hidden;

            panel.hidden = !abriendo;
            list.hidden = abriendo;
            toggle.setAttribute('aria-expanded', String(abriendo));

            if (abriendo) {
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                panel.querySelector('input:not([type=hidden])')?.focus();
            }
        });
    </script>
@endpush
