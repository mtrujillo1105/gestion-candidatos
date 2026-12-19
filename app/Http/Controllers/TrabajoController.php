<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TrabajoController extends Controller
{
    private const EXPERIENCIAS = ['1+ years', '2+ years', '5+ years', '10+ years'];

    private const ESTADOS = [
        'active' => 'Activo',
        'closed' => 'Cerrado',
    ];

    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $estado = (string) $request->query('estado', '');

        $query = DB::table('trabajos as t')
            ->leftJoin('area as a', 't.id_area', '=', 'a.id')
            ->select('t.*', 'a.nombre as nombre_area')
            ->selectSub(
                DB::table('trabajo_candidatos')
                    ->selectRaw('count(*)')
                    ->whereColumn('trabajo_candidatos.id_trabajo', 't.id'),
                'postulantes'
            );

        if ($buscar !== '') {
            $query->where(function ($q) use ($buscar) {
                $q->where('t.titulo', 'like', "%{$buscar}%")
                    ->orWhere('t.codigo', 'like', "%{$buscar}%");
            });
        }

        if ($estado !== '') {
            $query->where('t.estado', $estado);
        }

        $trabajos = $query
            //->orderByDesc('t.created_at')
            ->orderByDesc('t.id')
            ->paginate(10)
            ->through(function ($trabajo) {
                $trabajo->estado_label = self::ESTADOS[$trabajo->estado] ?? $trabajo->estado;

                return $trabajo;
            });

        return view('trabajos.index', [
            'trabajos' => $trabajos,
            'estados' => self::ESTADOS,
            'buscar' => $buscar,
            'estadoFiltro' => $estado,
        ]);
    }

    public function create()
    {
        return view('trabajos.create', $this->datosFormulario());
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['codigo'] = $data['codigo'] ?: $this->siguienteCodigo();
        $data = $this->normalizar($data);

        DB::table('trabajos')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('trabajos.index')->with('success', 'Postulación creada correctamente.');
    }

    public function show(Request $request, int $trabajo)
    {
        $registro = $this->buscarTrabajo($trabajo);
        $nombre = trim((string) $request->query('nombre', ''));
        $estado = (string) $request->query('estado', '');

        $estados = DB::table('etapa_seguimiento')->orderBy('id')->pluck('nombre', 'id');

        $ultimosSeguimientos = DB::table('seguimientos as s')
            ->join('trabajo_candidatos as tc', 's.id_trabajo_candidatos', '=', 'tc.id')
            ->where('tc.id_trabajo', $trabajo)
            ->select('s.*')
            ->orderBy('s.id')
            ->get()
            ->keyBy('id_trabajo_candidatos');

        $query = DB::table('trabajo_candidatos as tc')
            ->join('candidatos', 'tc.id_candidato', '=', 'candidatos.id')
            ->leftJoin('especialidad', 'candidatos.id_especialidad', '=', 'especialidad.id')
            ->where('tc.id_trabajo', $trabajo)
            ->select(
                'tc.id as aplicacion_id',
                'tc.id_candidato',
                'tc.fecha_postulacion',
                'tc.estado as estado_postulacion',
                'candidatos.codigo',
                'candidatos.nombres',
                'candidatos.apellidos',
                'candidatos.correo',
                'candidatos.telefono',
                'candidatos.telefono2',
                'candidatos.url_cv',
                'especialidad.nombre as nombre_especialidad'
            );

        if ($nombre !== '') {
            $query->where(function ($q) use ($nombre) {
                $q->where('candidatos.nombres', 'like', "%{$nombre}%")
                    ->orWhere('candidatos.apellidos', 'like', "%{$nombre}%")
                    ->orWhere('candidatos.codigo', 'like', "%{$nombre}%");
            });
        }

        if ($estado !== '') {
            $idsAplicacion = [];
            foreach ($ultimosSeguimientos as $idAplicacion => $seguimiento) {
                if ($estados->get($seguimiento->id_etapa_seguimiento) === $estado) {
                    $idsAplicacion[] = $idAplicacion;
                }
            }
            $query->whereIn('tc.id', $idsAplicacion ?: [0]);
        }

        $candidatos = $query
            ->orderByDesc('tc.id')
            ->paginate(10);

        return view('trabajos.show', [
            'trabajo' => $registro,
            'candidatos' => $candidatos,
            'estados' => $estados,
            'ultimosSeguimientos' => $ultimosSeguimientos,
            'nombre' => $nombre,
            'estado' => $estado,
        ]);
    }

    public function edit(int $trabajo)
    {
        $registro = $this->buscarTrabajo($trabajo);

        return view('trabajos.edit', array_merge($this->datosFormulario(), [
            'trabajo' => $registro,
        ]));
    }

    public function update(Request $request, int $trabajo)
    {
        $this->buscarTrabajo($trabajo);
        $data = $this->normalizar($this->validateData($request, $trabajo));

        DB::table('trabajos')->where('id', $trabajo)->update($data + ['updated_at' => now()]);

        return redirect()->route('trabajos.index')->with('success', 'Postulación actualizada correctamente.');
    }

    public function destroy(int $trabajo)
    {
        $this->buscarTrabajo($trabajo);

        DB::table('trabajo_candidatos')->where('id_trabajo', $trabajo)->delete();
        DB::table('trabajos')->where('id', $trabajo)->delete();

        return redirect()->route('trabajos.index')->with('success', 'Postulación eliminada correctamente.');
    }

    public function destroyCandidato(int $trabajo, int $candidato)
    {
        $this->buscarTrabajo($trabajo);

        DB::table('trabajo_candidatos')
            ->where('id_trabajo', $trabajo)
            ->where('id_candidato', $candidato)
            ->delete();

        return redirect()->route('trabajos.show', $trabajo)->with('success', 'Postulación eliminada correctamente.');
    }

    private function buscarTrabajo(int $id)
    {
        $registro = DB::table('trabajos as t')
            ->leftJoin('area as a', 't.id_area', '=', 'a.id')
            ->select('t.*', 'a.nombre as nombre_area')
            ->where('t.id', $id)
            ->first();

        abort_if(! $registro, 404);
        $registro->estado_label = self::ESTADOS[$registro->estado] ?? $registro->estado;

        return $registro;
    }

    private function datosFormulario(): array
    {
        return [
            'areas' => DB::table('area')->orderBy('id')->get(),
            'experiencias' => self::EXPERIENCIAS,
            'estados' => self::ESTADOS,
        ];
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        $reglaCodigo = Rule::unique('trabajos', 'codigo');

        if ($id) {
            $reglaCodigo->ignore($id);
        }

        return $request->validate([
            'codigo' => ['nullable', 'string', 'max:20', $reglaCodigo],
            'titulo' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
            'id_area' => ['nullable', 'exists:area,id'],
            'experiencia_minima' => ['nullable', 'string', 'max:50'],
            'vacantes' => ['required', 'integer', 'min:1'],
            'fecha_publicacion' => ['nullable', 'date'],
            'fecha_cierre' => ['nullable', 'date'],
            'estado' => ['required', Rule::in(array_keys(self::ESTADOS))],
            'ubicacion' => ['nullable', 'string', 'max:150'],
            'requisitos' => ['nullable', 'string'],
            'beneficios' => ['nullable', 'string'],
        ]);
    }

    private function normalizar(array $data): array
    {
        foreach (['descripcion', 'id_area', 'experiencia_minima', 'fecha_publicacion', 'fecha_cierre', 'ubicacion', 'requisitos', 'beneficios'] as $campo) {
            if (array_key_exists($campo, $data) && $data[$campo] === '') {
                $data[$campo] = null;
            }
        }

        return $data;
    }

    private function siguienteCodigo(): string
    {
        $ultimo = DB::table('trabajos')
            ->where('codigo', 'like', 'T%')
            ->pluck('codigo')
            ->map(fn ($codigo) => (int) substr($codigo, 1))
            ->max() ?? 0;

        return sprintf('T%03d', $ultimo + 1);
    }
}
