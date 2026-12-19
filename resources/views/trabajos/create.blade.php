@extends('layouts.app')

@section('title', 'Crear postulación · SkillSync')

@section('crumb', 'Postulaciones / Crear')

@section('content')
    <div class="page-heading">
        <h1>Crear postulación</h1>
        <span class="count">Completa los datos del puesto</span>
    </div>

    @include('trabajos._form', [
        'trabajo' => null,
        'action' => route('trabajos.store'),
        'method' => null,
        'submitLabel' => 'Guardar postulación',
    ])
@endsection
