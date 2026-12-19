@php
    $valor = fn (string $campo) => old($campo, $seguimiento ? $seguimiento->{$campo} : '');
    $fechaValor = fn (string $campo) => old(
        $campo,
        $seguimiento && $seguimiento->{$campo}
            ? \Illuminate\Support\Carbon::parse($seguimiento->{$campo})->format('Y-m-d\TH:i')
            : ''
    );
    $asuntoPorDefecto = $seguimiento
        ? $seguimiento->asunto
        : 'Entrevista con ' . $candidato->nombres . ' ' . $candidato->apellidos;
    $estadoActual = old('id_etapa_seguimiento', $seguimiento ? $seguimiento->id_etapa_seguimiento : $estados->keys()->first());
@endphp

@if ($errors->any())
    <div class="form-errors">
        <strong>Revisa los campos:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" class="form-card">
    @csrf
    @if (! empty($method))
        @method($method)
    @endif

    <div class="form-grid">
        <div class="field full">
            <label for="asunto">Asunto <span>*</span></label>
            <input id="asunto" name="asunto" type="text" value="{{ old('asunto', $asuntoPorDefecto) }}" required>
            @error('asunto') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="fecha_programada">Fecha y hora de la entrevista <span>*</span></label>
            <input id="fecha_programada" name="fecha_programada" type="datetime-local" value="{{ $fechaValor('fecha_programada') }}" required>
            @error('fecha_programada') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="id_etapa_seguimiento">Estado</label>
            <select id="id_etapa_seguimiento" name="id_etapa_seguimiento">
                @foreach ($estados as $id => $nombre)
                    <option value="{{ $id }}" {{ (int) $estadoActual === (int) $id ? 'selected' : '' }}>{{ $nombre }}</option>
                @endforeach
            </select>
            @error('id_etapa_seguimiento') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field full">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3">{{ $valor('descripcion') }}</textarea>
            @error('descripcion') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="proximo_contacto">Próximo contacto</label>
            <input id="proximo_contacto" name="proximo_contacto" type="datetime-local" value="{{ $fechaValor('proximo_contacto') }}">
            @error('proximo_contacto') <span class="field-error">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="secondary-btn" href="{{ route('interviews.index', $aplicacion->id) }}">Cancelar</a>
        <button class="primary-btn" type="submit">{{ $submitLabel }}</button>
    </div>
</form>

@if ($seguimiento)
    <form action="{{ route('interviews.destroy', [$aplicacion->id, $seguimiento->id]) }}" method="POST" class="delete-form" onsubmit="return confirm('¿Eliminar esta entrevista?');">
        @csrf
        @method('DELETE')
        <button class="danger-btn" type="submit">Eliminar entrevista</button>
    </form>
@endif
