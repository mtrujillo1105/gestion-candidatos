@extends('layouts.app')

@section('title', 'Editar candidato · SkillSync')

@section('content')
    <div class="page-heading">
        <h1>Editar candidato</h1>
        <span class="count">{{ $candidato->codigo }} · {{ $candidato->nombres }} {{ $candidato->apellidos }}</span>
    </div>

    @include('candidates._form', [
        'candidato' => $candidato,
        'action' => route('candidates.update', $candidato->id),
        'method' => 'PUT',
        'submitLabel' => 'Guardar cambios',
    ])
@endsection
