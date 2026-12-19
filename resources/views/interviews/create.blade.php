@extends('layouts.app')

@section('title', 'Programar entrevista · SkillSync')

@section('content')
    <div class="page-heading">
        <h1>Programar entrevista</h1>
        <span class="count">{{ $candidato->codigo }} · {{ $candidato->nombres }} {{ $candidato->apellidos }}</span>
    </div>

    @include('interviews._form', [
        'aplicacion' => $aplicacion,
        'candidato' => $candidato,
        'action' => route('interviews.store', $aplicacion->id),
        'method' => null,
        'submitLabel' => 'Programar entrevista',
    ])
@endsection
