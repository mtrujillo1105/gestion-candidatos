@php
    $valor = fn (string $campo) => old($campo, $trabajo ? $trabajo->{$campo} : '');
    $areaActual = old('id_area', $trabajo ? $trabajo->id_area : '');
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
        <div class="field">
            <label for="codigo">Código <span class="field-hint">(se genera automáticamente)</span></label>
            <input id="codigo" name="codigo" type="text" value="{{ $valor('codigo') }}" maxlength="20">
            @error('codigo') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="estado">Estado <span>*</span></label>
            <select id="estado" name="estado">
                @foreach ($estados as $clave => $nombre)
                    <option value="{{ $clave }}" {{ $valor('estado') === $clave ? 'selected' : '' }}>{{ $nombre }}</option>
                @endforeach
            </select>
            @error('estado') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field full">
            <label for="titulo">Título de la postulación <span>*</span></label>
            <input id="titulo" name="titulo" type="text" value="{{ $valor('titulo') }}" maxlength="150" required>
            @error('titulo') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field full">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3">{{ $valor('descripcion') }}</textarea>
            @error('descripcion') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="id_area">Área</label>
            <select id="id_area" name="id_area">
                <option value="">Sin área</option>
                @foreach ($areas as $area)
                    <option value="{{ $area->id }}" {{ (string) $areaActual === (string) $area->id ? 'selected' : '' }}>{{ $area->nombre }}</option>
                @endforeach
            </select>
            @error('id_area') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="experiencia_minima">Experiencia mínima</label>
            <select id="experiencia_minima" name="experiencia_minima">
                <option value="">Sin especificar</option>
                @foreach ($experiencias as $experiencia)
                    <option value="{{ $experiencia }}" {{ $valor('experiencia_minima') === $experiencia ? 'selected' : '' }}>{{ $experiencia }}</option>
                @endforeach
            </select>
            @error('experiencia_minima') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="vacantes">Vacantes <span>*</span></label>
            <input id="vacantes" name="vacantes" type="number" min="1" value="{{ $valor('vacantes') !== '' ? $valor('vacantes') : 1 }}" required>
            @error('vacantes') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="ubicacion">Ubicación</label>
            <input id="ubicacion" name="ubicacion" type="text" value="{{ $valor('ubicacion') }}" maxlength="150">
            @error('ubicacion') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="fecha_publicacion">Fecha de publicación</label>
            <input id="fecha_publicacion" name="fecha_publicacion" type="date" value="{{ $valor('fecha_publicacion') }}">
            @error('fecha_publicacion') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="fecha_cierre">Fecha de cierre</label>
            <input id="fecha_cierre" name="fecha_cierre" type="date" value="{{ $valor('fecha_cierre') }}">
            @error('fecha_cierre') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field full">
            <label for="requisitos">Requisitos</label>
            <textarea id="requisitos" name="requisitos" rows="3">{{ $valor('requisitos') }}</textarea>
            @error('requisitos') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field full">
            <label for="beneficios">Beneficios</label>
            <textarea id="beneficios" name="beneficios" rows="3">{{ $valor('beneficios') }}</textarea>
            @error('beneficios') <span class="field-error">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="secondary-btn" href="{{ route('trabajos.index') }}">Cancelar</a>
        <button class="primary-btn" type="submit">{{ $submitLabel }}</button>
    </div>
</form>
