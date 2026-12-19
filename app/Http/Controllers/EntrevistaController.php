<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EntrevistaController extends Controller
{
    public function index(int $aplicacion)
    {
        $aplicacion = $this->trabajoCandidato($aplicacion);
        $candidato = DB::table('candidatos')->find($aplicacion->id_candidato);

        return view('interviews.index', [
            'aplicacion' => $aplicacion,
            'candidato' => $candidato,
            'idTrabajo' => $aplicacion->id_trabajo,
            'entrevistas' => DB::table('seguimientos')
                ->where('id_trabajo_candidatos', $aplicacion->id)
                ->where('tipo', 'entrevista')
                ->orderByDesc('fecha_programada')
                ->get(),
            'estados' => $this->estados(),
            'menuContext' => 'trabajos',
        ]);
    }

    public function create(int $aplicacion)
    {
        $aplicacion = $this->trabajoCandidato($aplicacion);
        $candidato = DB::table('candidatos')->find($aplicacion->id_candidato);

        return view('interviews.create', [
            'aplicacion' => $aplicacion,
            'candidato' => $candidato,
            'idTrabajo' => $aplicacion->id_trabajo,
            'seguimiento' => null,
            'estados' => $this->estados(),
            'menuContext' => 'trabajos',
        ]);
    }

    public function store(Request $request, int $aplicacion)
    {
        $aplicacion = $this->trabajoCandidato($aplicacion);
        $data = $this->validateData($request);

        DB::table('seguimientos')->insert([
            'id_trabajo_candidatos' => $aplicacion->id,
            'id_usuario' => $this->usuarioId(),
            'tipo' => 'entrevista',
            'asunto' => $data['asunto'],
            'descripcion' => $data['descripcion'],
            'fecha_programada' => $this->fecha($data['fecha_programada']),
            'fecha_realizada' => null,
            'id_etapa_seguimiento' => (int) $data['id_etapa_seguimiento'],
            'resultado' => null,
            'proximo_contacto' => $this->fecha($data['proximo_contacto'] ?? null),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('interviews.index', $aplicacion->id)->with('success', 'Entrevista programada correctamente.');
    }

    public function edit(int $aplicacion, int $seguimiento)
    {
        $aplicacion = $this->trabajoCandidato($aplicacion);
        $candidato = DB::table('candidatos')->find($aplicacion->id_candidato);
        $seguimiento = $this->seguimiento($aplicacion->id, $seguimiento);

        return view('interviews.edit', [
            'aplicacion' => $aplicacion,
            'candidato' => $candidato,
            'idTrabajo' => $aplicacion->id_trabajo,
            'seguimiento' => $seguimiento,
            'estados' => $this->estados(),
            'menuContext' => 'trabajos',
        ]);
    }

    public function update(Request $request, int $aplicacion, int $seguimiento)
    {
        $aplicacion = $this->trabajoCandidato($aplicacion);
        $this->seguimiento($aplicacion->id, $seguimiento);
        $data = $this->validateData($request);

        DB::table('seguimientos')->where('id', $seguimiento)->update([
            'asunto' => $data['asunto'],
            'descripcion' => $data['descripcion'],
            'fecha_programada' => $this->fecha($data['fecha_programada']),
            'id_etapa_seguimiento' => (int) $data['id_etapa_seguimiento'],
            'proximo_contacto' => $this->fecha($data['proximo_contacto'] ?? null),
            'updated_at' => now(),
        ]);

        return redirect()->route('interviews.index', $aplicacion->id)->with('success', 'Entrevista actualizada correctamente.');
    }

    public function destroy(int $aplicacion, int $seguimiento)
    {
        $aplicacion = $this->trabajoCandidato($aplicacion);
        $this->seguimiento($aplicacion->id, $seguimiento);

        DB::table('seguimientos')->where('id', $seguimiento)->delete();

        return redirect()->route('interviews.index', $aplicacion->id)->with('success', 'Entrevista eliminada correctamente.');
    }

    private function trabajoCandidato(int $id): object
    {
        $aplicacion = DB::table('trabajo_candidatos')->find($id);

        abort_unless($aplicacion, 404);

        return $aplicacion;
    }

    private function seguimiento(int $idAplicacion, int $id): object
    {
        $seguimiento = DB::table('seguimientos')
            ->where('id', $id)
            ->where('id_trabajo_candidatos', $idAplicacion)
            ->where('tipo', 'entrevista')
            ->first();

        abort_unless($seguimiento, 404);

        return $seguimiento;
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'asunto' => ['required', 'string', 'max:150'],
            'fecha_programada' => ['required', 'date'],
            'descripcion' => ['nullable', 'string'],
            'id_etapa_seguimiento' => ['required', 'exists:etapa_seguimiento,id'],
            'proximo_contacto' => ['nullable', 'date'],
        ]);

        if (($data['descripcion'] ?? null) === '') {
            $data['descripcion'] = null;
        }

        return $data;
    }

    private function fecha(?string $valor): ?string
    {
        return $valor ? Carbon::parse($valor)->format('Y-m-d H:i:s') : null;
    }

    private function usuarioId(): int
    {
        $email = 'reclutador@skillsync.test';
        $usuario = DB::table('users')->where('email', $email)->first();

        if ($usuario) {
            return (int) $usuario->id;
        }

        return 1;
    }

    private function estados()
    {
        return DB::table('etapa_seguimiento')->orderBy('id')->pluck('nombre', 'id');
    }
}
