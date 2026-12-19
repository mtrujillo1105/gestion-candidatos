@php
    $value = fn (string $field) => old($field, $candidato ? $candidato->{$field} : '');
    $areas = $areas ?? collect();
    $especialidades = $especialidades ?? collect();
    $idEspecialidadActual = (int) old('id_especialidad', $candidato?->id_especialidad ?? 0);
    $especialidadActual = $especialidades->firstWhere('id', $idEspecialidadActual);
    $idAreaActual = (int) old('area_id', $especialidadActual?->id_area ?? $areas->first()?->id ?? 0);
    $cvUrl = function (?string $ruta): ?string {
        if (! $ruta) {
            return null;
        }
        if (str_starts_with($ruta, 'http')) {
            return $ruta;
        }
        if (str_starts_with($ruta, 'cvs/')) {
            return \Illuminate\Support\Facades\Storage::url($ruta);
        }
        return null;
    };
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

<form action="{{ $action }}" method="POST" class="form-card" enctype="multipart/form-data">
    @csrf
    @if (! empty($method))
        @method($method)
    @endif

    <div class="form-grid">
        <div class="field">
            <label for="codigo">Código</label>
            <input id="codigo" name="codigo" type="text" value="{{ $value('codigo') }}" placeholder="Se genera automáticamente">
            @error('codigo') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                @foreach (['registrado' => 'Registrado', 'Aprobado' => 'Aprobado', 'rechazado' => 'Rechazado'] as $key => $label)
                    <option value="{{ $key }}" {{ $value('estado') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('estado') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="nombres">Nombres <span>*</span></label>
            <input id="nombres" name="nombres" type="text" value="{{ $value('nombres') }}" required>
            @error('nombres') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="apellidos">Apellidos <span>*</span></label>
            <input id="apellidos" name="apellidos" type="text" value="{{ $value('apellidos') }}" required>
            @error('apellidos') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="correo">Correo electrónico <span>*</span></label>
            <input id="correo" name="correo" type="email" value="{{ $value('correo') }}" required>
            @error('correo') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input id="fecha_nacimiento" name="fecha_nacimiento" type="date" value="{{ $value('fecha_nacimiento') }}">
            @error('fecha_nacimiento') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="tipo_documento">Tipo de documento</label>
            <select id="tipo_documento" name="tipo_documento">
                @foreach (['DNI' => 'DNI', 'Carnet de extranjería' => 'Carnet de extranjería', 'Pasaporte' => 'Pasaporte'] as $key => $label)
                    <option value="{{ $key }}" {{ $value('tipo_documento') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('tipo_documento') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="numero_documento">Número de documento</label>
            <input id="numero_documento" name="numero_documento" type="text" value="{{ $value('numero_documento') }}">
            @error('numero_documento') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="telefono">Teléfono 1</label>
            <input id="telefono" name="telefono" type="text" value="{{ $value('telefono') }}">
            @error('telefono') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="telefono2">Teléfono 2</label>
            <input id="telefono2" name="telefono2" type="text" value="{{ $value('telefono2') }}">
            @error('telefono2') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="area_id">Área</label>
            <select id="area_id" name="area_id">
                @foreach ($areas as $area)
                    <option value="{{ $area->id }}" {{ $idAreaActual === (int) $area->id ? 'selected' : '' }}>{{ $area->nombre }}</option>
                @endforeach
            </select>
            @error('area_id') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field">
            <label for="id_especialidad">Especialidad</label>
            <select id="id_especialidad" name="id_especialidad">
                <option value="">Sin especificar</option>
                @foreach ($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" data-area="{{ $especialidad->id_area }}"
                        {{ $idEspecialidadActual === (int) $especialidad->id ? 'selected' : '' }}>
                        {{ $especialidad->nombre }}
                    </option>
                @endforeach
            </select>
            @error('id_especialidad') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field full">
            <label for="direccion">Dirección</label>
            <input id="direccion" name="direccion" type="text" value="{{ $value('direccion') }}">
            @error('direccion') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field full">
            <label for="cv">Currículum</label>
            @if ($cvUrl($value('url_cv')))
                <a class="cv-current" href="{{ $cvUrl($value('url_cv')) }}" target="_blank" rel="noopener">
                    Ver CV subido
                </a>
            @endif
            <input id="cv" name="cv" type="file" accept=".pdf,.doc,.docx">
            <small class="field-hint">PDF, DOC o DOCX · máximo 5 MB. Si subes uno nuevo, reemplazará el actual.</small>
            @error('cv') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="field full">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="3">{{ $value('observaciones') }}</textarea>
            @error('observaciones') <span class="field-error">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="secondary-btn" href="{{ route('candidates') }}">Cancelar</a>
        <button class="primary-btn" type="submit">{{ $submitLabel }}</button>
    </div>
</form>

@push('scripts')
    <script>
        (() => {
            const area = document.getElementById('area_id');
            const especialidad = document.getElementById('id_especialidad');

            if (!area || !especialidad) {
                return;
            }

            const filtrar = () => {
                let seleccionVisible = false;

                [...especialidad.options].forEach(opcion => {
                    if (!opcion.dataset.area) {
                        return;
                    }

                    opcion.hidden = opcion.dataset.area !== area.value;

                    if (opcion.selected && !opcion.hidden) {
                        seleccionVisible = true;
                    }
                });

                if (!seleccionVisible) {
                    especialidad.value = '';
                }
            };

            area.addEventListener('change', filtrar);
            filtrar();
        })();
    </script>
@endpush
