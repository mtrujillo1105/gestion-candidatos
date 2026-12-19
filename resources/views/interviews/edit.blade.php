@extends('layouts.app')

@section('title', 'Editar entrevista · SkillSync')

@section('content')
    <div class="page-heading">
        <h1>Editar entrevista</h1>
        <span class="count">{{ $candidato->codigo }} · {{ $candidato->nombres }} {{ $candidato->apellidos }}</span>
    </div>

    @include('interviews._form', [
        'aplicacion' => $aplicacion,
        'candidato' => $candidato,
        'action' => route('interviews.update', [$aplicacion->id, $seguimiento->id]),
        'method' => 'PUT',
        'submitLabel' => 'Guardar cambios',
    ])
@endsection
