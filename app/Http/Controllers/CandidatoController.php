<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CandidatoController extends Controller
{
    public function index(Request $request)
    {
        $areas = DB::table('area')->orderBy('id')->pluck('nombre', 'id');
        $especialidades = DB::table('especialidad')->orderBy('id')->get()->keyBy('id');

        $ultimosSeguimientos = DB::table('seguimientos as s')
            ->join('trabajo_candidatos as tc', 's.id_trabajo_candidatos', '=', 'tc.id')
            ->select('s.*', 'tc.id_candidato')
            ->orderBy('s.id')
            ->get()
            ->keyBy('id_candidato');

        $nombre = trim((string) $request->query('nombre', ''));
        $area = (string) $request->query('area', '');
        $especialidad = (string) $request->query('especialidad', '');
        $estado = (string) $request->query('estado', '');

        $query = DB::table('candidatos');

        if ($nombre !== '') {
            $query->where(function ($q) use ($nombre) {
                $q->where('nombres', 'like', "%{$nombre}%")
                    ->orWhere('apellidos', 'like', "%{$nombre}%");
            });
        }

        if ($area !== '') {
            $idsArea = [];
            foreach ($especialidades as $idEsp => $esp) {
                if ($esp->id_area == $area) {
                    $idsArea[] = $idEsp;
                }
            }
            $query->whereIn('id_especialidad', $idsArea ?: [0]);
        }

        if ($especialidad !== '') {
            $query->where('id_especialidad', $especialidad);
        }

        if ($estado !== '') {
            $query->where('estado', $estado);
        }

        $candidatos = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->through(function ($candidato) use ($areas, $especialidades) {
                $esp = $candidato->id_especialidad
                    ? $especialidades->get($candidato->id_especialidad)
                    : null;

                $candidato->nombre_area = $esp ? $areas->get($esp->id_area) : null;
                $candidato->nombre_especialidad = $esp?->nombre;

                return $candidato;
            });

        $trabajos = DB::table('trabajos')
            ->where('estado', '!=', 'closed')
            ->orderBy('id', 'desc')
            ->pluck('titulo', 'id');

        return view('candidates', [
            'candidatos' => $candidatos,
            'entrevistas' => DB::table('seguimientos as s')
                ->join('trabajo_candidatos as tc', 's.id_trabajo_candidatos', '=', 'tc.id')
                ->where('s.tipo', 'entrevista')
                ->select('s.*', 'tc.id_candidato')
                ->orderBy('s.fecha_programada')
                ->get()
                ->keyBy('id_candidato'),
            'ultimosSeguimientos' => $ultimosSeguimientos,
            'areas' => $areas,
            'especialidades' => $especialidades,
            'filtroArea' => $area,
            'filtroEspecialidad' => $especialidad,
            'filtroEstado' => $estado,
            'trabajos' => $trabajos,
        ]);
    }

    public function create()
    {
        return view('candidates.create', [
            'areas' => DB::table('area')->orderBy('id')->get(),
            'especialidades' => DB::table('especialidad')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data = array_merge($data, $this->datosEspecialidad($data));
        unset($data['area_id']);

        if ($request->hasFile('cv')) {
            $data['url_cv'] = $request->file('cv')->store('cvs', 'public');
        }

        $data['codigo'] = filled($data['codigo']) ? $data['codigo'] : $this->nextCodigo();
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('candidatos')->insert($data);

        return redirect()->route('candidates')->with('success', 'Candidato agregado correctamente.');
    }

    public function edit(int $candidato)
    {
        $candidato = DB::table('candidatos')->find($candidato);

        abort_unless($candidato, 404);

        return view('candidates.edit', array_merge(compact('candidato'), [
            'areas' => DB::table('area')->orderBy('id')->get(),
            'especialidades' => DB::table('especialidad')->orderBy('id')->get(),
        ]));
    }

    public function update(Request $request, int $candidato)
    {
        $actual = DB::table('candidatos')->find($candidato);

        abort_unless($actual, 404);

        $data = $this->validateData($request, $actual->id);
        $data = array_merge($data, $this->datosEspecialidad($data));
        unset($data['area_id']);

        if ($request->hasFile('cv')) {
            if ($actual->url_cv && str_starts_with($actual->url_cv, 'cvs/')) {
                Storage::disk('public')->delete($actual->url_cv);
            }

            $data['url_cv'] = $request->file('cv')->store('cvs', 'public');
        }

        if (blank($data['codigo'])) {
            $data['codigo'] = $actual->codigo;
        }

        $data['updated_at'] = now();

        DB::table('candidatos')->where('id', $actual->id)->update($data);

        return redirect()->route('candidates')->with('success', 'Candidato actualizado correctamente.');
    }

    public function destroy(int $candidato)
    {
        $actual = DB::table('candidatos')->find($candidato);

        abort_unless($actual, 404);

        if ($actual->url_cv && str_starts_with($actual->url_cv, 'cvs/')) {
            Storage::disk('public')->delete($actual->url_cv);
        }

        DB::table('candidatos')->where('id', $actual->id)->delete();

        return redirect()->route('candidates')->with('success', 'Candidato eliminado correctamente.');
    }

    public function bulkAddToTrabajo(Request $request)
    {
        $candidatos = $request->input('candidatos', []);
        $trabajo = (int) $request->input('trabajo');

        if (empty($candidatos) || $trabajo <= 0) {
            return back()->with('error', 'Selecciona candidatos y una postulación.');
        }

        $trabajoExists = DB::table('trabajos')->where('id', $trabajo)->exists();
        if (!$trabajoExists) {
            return back()->with('error', 'La postulación no existe.');
        }

        $count = 0;
        foreach ($candidatos as $idCandidato) {
            $candidatoExists = DB::table('candidatos')->where('id', $idCandidato)->exists();
            if (!$candidatoExists) {
                continue;
            }

            $already = DB::table('trabajo_candidatos')
                ->where('id_candidato', $idCandidato)
                ->where('id_trabajo', $trabajo)
                ->exists();

            if (!$already) {
                DB::table('trabajo_candidatos')->insert([
                    'id_candidato' => $idCandidato,
                    'id_trabajo' => $trabajo,
                    'fecha_postulacion' => now()->toDateString(),
                    'estado' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $count++;
            }
        }

        return back()->with('success', "Se agregaron $count candidato(s) a la postulación correctamente.");
    }

    private function datosEspecialidad(array $data): array
    {
        return [
            'id_especialidad' => !empty($data['id_especialidad']) ? (int) $data['id_especialidad'] : null,
        ];
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        $codigoRule = ['nullable', 'string', 'max:20'];

        if ($id) {
            $codigoRule[] = Rule::unique('candidatos', 'codigo')->ignore($id);
        } else {
            $codigoRule[] = Rule::unique('candidatos', 'codigo');
        }

        $data = $request->validate([
            'codigo' => $codigoRule,
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'telefono2' => ['nullable', 'string', 'max:30'],
            'tipo_documento' => ['nullable', 'string', 'max:30'],
            'numero_documento' => ['nullable', 'string', 'max:30'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'area_id' => ['nullable', 'exists:area,id'],
            'id_especialidad' => ['nullable', 'exists:especialidad,id'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'observaciones' => ['nullable', 'string'],
            'estado' => ['required', Rule::in(['registrado', 'en_revision', 'entrevistado', 'contratado', 'aprobado', 'Aprobado', 'rechazado'])],
        ]);

        unset($data['cv']);

        foreach ([
            'codigo', 'telefono', 'telefono2', 'tipo_documento', 'numero_documento',
            'direccion', 'fecha_nacimiento', 'observaciones',
        ] as $field) {
            if (($data[$field] ?? null) === '') {
                $data[$field] = null;
            }
        }

        return $data;
    }

    public function calendar()
    {
        $areas = DB::table('area')->pluck('nombre', 'id');
        $especialidades = DB::table('especialidad')->get()->keyBy('id');
        
        $ultimosSeguimientos = DB::table('seguimientos as s2')
            ->join('trabajo_candidatos as tc2', 's2.id_trabajo_candidatos', '=', 'tc2.id')
            ->where('s2.id_etapa_seguimiento', 4)
            ->selectRaw('MAX(s2.id)')
            ->groupBy('tc2.id_candidato');

        $candidatos = DB::table('candidatos as c')
            ->join('trabajo_candidatos as tc', 'c.id', '=', 'tc.id_candidato')
            ->join('seguimientos as s', 'tc.id', '=', 's.id_trabajo_candidatos')
            ->join('etapa_seguimiento as es', 's.id_etapa_seguimiento', '=', 'es.id')
            ->whereIn('s.id', $ultimosSeguimientos)
            ->where('es.nombre', 'Reunión confirmada')
            ->select(
                'c.id',
                'c.codigo',
                'c.nombres',
                'c.apellidos',
                'c.telefono',
                'c.telefono2',
                'c.id_especialidad',
                's.fecha_programada',
                's.asunto',
                's.descripcion',
                'tc.id as trabajo_candidato_id'
            )
            ->orderBy('s.fecha_programada')
            ->get()
            ->map(function ($candidato) use ($areas, $especialidades) {
                $especialidad = $candidato->id_especialidad
                    ? $especialidades->get($candidato->id_especialidad)
                    : null;

                $candidato->nombre_area = $especialidad ? $areas->get($especialidad->id_area) : null;
                $candidato->nombre_especialidad = $especialidad?->nombre;

                return $candidato;
            });

        $events = $candidatos->map(function ($c) {
            return [
                'title' => $c->nombres . ' ' . $c->apellidos,
                'start' => $c->fecha_programada,
                'extendedProps' => [
                    'codigo' => $c->codigo,
                    'especialidad' => $c->nombre_especialidad,
                    'area' => $c->nombre_area,
                    'telefono' => $c->telefono,
                    'asunto' => $c->asunto,
                    'descripcion' => $c->descripcion,
                ]
            ];
        })->toArray();

        return view('calendar', [
            'candidatos' => $candidatos,
            'events' => $events,
        ]);
    }

    private function nextCodigo(): string
    {
        $lastId = (int) (DB::table('candidatos')->max('id') ?? 0);

        return 'P' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
    }
}
