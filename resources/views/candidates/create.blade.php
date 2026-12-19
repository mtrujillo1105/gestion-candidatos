@extends('layouts.app')

@section('title', 'Nuevo candidato · SkillSync')

@section('content')
    <div class="page-heading">
        <h1>Nuevo candidato</h1>
        <span class="count">Completa los datos del postulante</span>
    </div>

    @include('candidates._form', [
        'candidato' => null,
        'action' => route('candidates.store'),
        'method' => null,
        'submitLabel' => 'Guardar candidato',
    ])
@endsection
