@extends('layouts.app')

@section('title', 'Calendario · SkillSync')

@section('crumb', 'Calendario')

@section('content')
    <div class="page-heading">
        <h1>Calendario de reuniones confirmadas</h1>
        <span class="count">{{ $candidatos->count() }} reuniones programadas</span>
    </div>

    <div id="calendar-container" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 40px; min-height: 600px;">
        <div id="calendar"></div>
    </div>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const events = @json($events);

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                locale: 'es',
                events: events,
                eventClick: function(info) {
                    const props = info.event.extendedProps;
                    alert(
                        'Candidato: ' + info.event.title + '\n' +
                        'Código: ' + props.codigo + '\n' +
                        'Especialidad: ' + (props.especialidad || '—') + '\n' +
                        'Área: ' + (props.area || '—') + '\n' +
                        'Teléfono: ' + (props.telefono || '—') + '\n' +
                        'Asunto: ' + (props.asunto || '—') + '\n' +
                        'Descripción: ' + (props.descripcion || '—')
                    );
                },
                eventDisplay: 'block',
                height: '550px'
            });

            calendar.render();
        });
    </script>
@endsection
