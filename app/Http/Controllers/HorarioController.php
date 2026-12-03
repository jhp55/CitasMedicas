<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;
use App\Models\Medico;
use Illuminate\Validation\ValidationException;

class HorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::with('medico.user')->orderBy('medico_id')->orderBy('dia_semana')->orderBy('hora_inicio')->paginate(20);
        return view('horarios.index', compact('horarios'));
    }

    public function create()
    {
        $medicos = Medico::with('user')->orderBy('id')->get();
        return view('horarios.create', compact('medicos'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $this->ensureNoOverlap($data);
        $data['disponible'] = $request->boolean('disponible');
        Horario::create($data);
        return redirect()->route('horarios.index')->with('success', 'Horario registrado correctamente.');
    }

    public function show(Horario $horario)
    {
        $horario->load('medico.user', 'citas');
        return view('horarios.show', compact('horario'));
    }

    public function edit(Horario $horario)
    {
        $medicos = Medico::with('user')->orderBy('id')->get();
        return view('horarios.edit', compact('horario', 'medicos'));
    }

    public function update(Request $request, Horario $horario)
    {
        $data = $this->validateData($request);
        $this->ensureNoOverlap($data, $horario->id);
        $data['disponible'] = $request->boolean('disponible');
        $horario->update($data);
        return redirect()->route('horarios.index')->with('success', 'Horario actualizado correctamente.');
    }

    public function destroy(Horario $horario)
    {
        if ($horario->citas()->exists()) {
            return back()->withErrors(['horario' => 'No se puede eliminar este horario porque tiene citas asociadas.']);
        }
        $horario->delete();
        return redirect()->route('horarios.index')->with('success', 'Horario eliminado correctamente.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'medico_id' => ['required','integer','exists:medicos,id'],
            'dia_semana' => ['required','integer','between:1,7'],
            'hora_inicio' => ['required','date_format:H:i'],
            'hora_fin' => ['required','date_format:H:i','after:hora_inicio'],
            'disponible' => ['nullable','boolean'],
        ]);
    }

    private function ensureNoOverlap(array $data, ?int $ignoreId = null): void
    {
        if (empty($data['disponible'])) return;

        $query = Horario::where('medico_id', $data['medico_id'])
            ->where('dia_semana', $data['dia_semana'])
            ->where('disponible', true)
            ->where('hora_inicio', '<', $data['hora_fin'])
            ->where('hora_fin', '>', $data['hora_inicio']);

        if ($ignoreId) $query->where('id', '!=', $ignoreId);

        if ($query->exists()) {
            throw ValidationException::withMessages(['hora_inicio' => 'Este horario se cruza con otro horario activo del mismo médico.']);
        }
    }
}
