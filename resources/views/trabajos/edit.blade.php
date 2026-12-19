@extends('layouts.app')

@section('title', 'Editar postulación · SkillSync')

@section('crumb', 'Postulaciones / Editar')

@section('content')
    <div class="page-heading">
        <h1>Editar postulación</h1>
        <span class="count">{{ $trabajo->codigo }}</span>
    </div>

    @include('trabajos._form', [
        'trabajo' => $trabajo,
        'action' => route('trabajos.update', $trabajo->id),
        'method' => 'PUT',
        'submitLabel' => 'Actualizar postulación',
    ])
@endsection
