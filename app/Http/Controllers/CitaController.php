<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Horario;
use App\Models\Medico;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CitaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Cita::with('paciente.user', 'medico.user', 'medico.especialidades', 'historiaClinica');

        if ($user->role === 'paciente') {
            $query->where('paciente_id', $user->paciente->id);
            $view = 'paciente.citas';
        } elseif ($user->role === 'medico') {
            $query->where('medico_id', $user->medico->id);
            $view = 'medico.agenda';
        } else {
            $view = 'citas.index';
        }

        $citas = $query->orderBy('fecha')->orderBy('hora_inicio')->paginate(15);
        return view($view, compact('citas'));
    }

    public function create()
    {
        $medicos = Medico::with('user', 'especialidades')->get();
        $horarios = Horario::where('disponible', true)->get();
        return view('paciente.agendar', compact('medicos', 'horarios'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'paciente', 403);

        $validated = $request->validate([
            'medico_id' => ['required', 'exists:medicos,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'motivo' => ['nullable', 'string', 'max:1000'],
        ]);

        $pacienteId = $request->user()->paciente->id;
        $horaInicio = Carbon::createFromFormat('H:i', $validated['hora_inicio']);
        $horaFin = $horaInicio->copy()->addMinutes(30);
        if (!in_array((int) $horaInicio->format('i'), [0, 30], true)) {
            throw ValidationException::withMessages(['hora_inicio' => 'Las citas comienzan en intervalos de 30 minutos (00 o 30).']);
        }
        $fecha = Carbon::parse($validated['fecha']);

        $horario = Horario::where('medico_id', $validated['medico_id'])
            ->where('dia_semana', $fecha->dayOfWeekIso)
            ->where('disponible', true)
            ->where('hora_inicio', '<=', $horaInicio->format('H:i:s'))
            ->where('hora_fin', '>=', $horaFin->format('H:i:s'))
            ->first();

        if (!$horario) {
            throw ValidationException::withMessages(['hora_inicio' => 'El médico no tiene disponibilidad para ese día y horario.']);
        }

        $ocupada = Cita::where('medico_id', $validated['medico_id'])
            ->whereDate('fecha', $fecha->toDateString())
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->where('hora_inicio', '<', $horaFin->format('H:i:s'))
            ->where('hora_fin', '>', $horaInicio->format('H:i:s'))
            ->exists();

        if ($ocupada) {
            throw ValidationException::withMessages(['hora_inicio' => 'Ese horario ya está ocupado. Selecciona otra hora.']);
        }

        $pacienteOcupado = Cita::where('paciente_id', $pacienteId)
            ->whereDate('fecha', $fecha->toDateString())
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->where('hora_inicio', '<', $horaFin->format('H:i:s'))
            ->where('hora_fin', '>', $horaInicio->format('H:i:s'))
            ->exists();

        if ($pacienteOcupado) {
            throw ValidationException::withMessages(['hora_inicio' => 'Ya tienes otra cita en ese horario.']);
        }

        Cita::create([
            'paciente_id' => $pacienteId,
            'medico_id' => $validated['medico_id'],
            'horario_id' => $horario->id,
            'fecha' => $fecha->toDateString(),
            'hora_inicio' => $horaInicio->format('H:i:s'),
            'hora_fin' => $horaFin->format('H:i:s'),
            'motivo' => $validated['motivo'] ?? null,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.index')->with('success', 'Tu cita fue solicitada correctamente.');
    }

    public function show(Cita $cita)
    {
        $this->authorizeCita(request(), $cita);
        $cita->load('paciente.user', 'medico.user', 'historiaClinica.formulaMedica.detalles.medicamento');
        return view('citas.show', compact('cita'));
    }

    public function cancelar(Request $request, Cita $cita)
    {
        $this->authorizeCita($request, $cita);
        abort_if(in_array($cita->estado, ['cancelada', 'completada']), 422, 'Esta cita ya no se puede cancelar.');
        $cita->update(['estado' => 'cancelada']);
        return back()->with('success', 'La cita fue cancelada.');
    }

    public function confirmar(Request $request, Cita $cita)
    {
        abort_unless($request->user()->role === 'medico' && $request->user()->medico?->id === $cita->medico_id, 403);
        abort_if($cita->estado !== 'pendiente', 422, 'Solo se pueden confirmar citas pendientes.');
        $cita->update(['estado' => 'confirmada']);
        return back()->with('success', 'La cita fue confirmada.');
    }

    public function reprogramar(Request $request, Cita $cita)
    {
        abort_unless($request->user()->role === 'paciente' && $request->user()->paciente?->id === $cita->paciente_id, 403);
        abort_if(in_array($cita->estado, ['cancelada', 'completada']), 422);

        $data = $request->validate([
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
        ]);

        $fecha = Carbon::parse($data['fecha']);
        $inicio = Carbon::createFromFormat('H:i', $data['hora_inicio']);
        $fin = $inicio->copy()->addMinutes(30);
        if (!in_array((int) $inicio->format('i'), [0, 30], true)) {
            throw ValidationException::withMessages(['hora_inicio' => 'Las citas comienzan en intervalos de 30 minutos (00 o 30).']);
        }

        $horario = Horario::where('medico_id', $cita->medico_id)
            ->where('dia_semana', $fecha->dayOfWeekIso)->where('disponible', true)
            ->where('hora_inicio', '<=', $inicio->format('H:i:s'))
            ->where('hora_fin', '>=', $fin->format('H:i:s'))->first();

        if (!$horario) {
            throw ValidationException::withMessages(['hora_inicio' => 'No existe disponibilidad del médico en ese horario.']);
        }

        $ocupada = Cita::where('medico_id', $cita->medico_id)->whereDate('fecha', $fecha->toDateString())
            ->where('id', '!=', $cita->id)->whereIn('estado', ['pendiente', 'confirmada'])
            ->where('hora_inicio', '<', $fin->format('H:i:s'))->where('hora_fin', '>', $inicio->format('H:i:s'))->exists();

        if ($ocupada) {
            throw ValidationException::withMessages(['hora_inicio' => 'Ese horario ya está ocupado.']);
        }

        $pacienteOcupado = Cita::where('paciente_id', $cita->paciente_id)
            ->whereDate('fecha', $fecha->toDateString())
            ->where('id', '!=', $cita->id)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->where('hora_inicio', '<', $fin->format('H:i:s'))
            ->where('hora_fin', '>', $inicio->format('H:i:s'))
            ->exists();

        if ($pacienteOcupado) {
            throw ValidationException::withMessages(['hora_inicio' => 'Ya tienes otra cita en ese horario.']);
        }

        $cita->update([
            'fecha' => $fecha->toDateString(),
            'hora_inicio' => $inicio->format('H:i:s'),
            'hora_fin' => $fin->format('H:i:s'),
            'horario_id' => $horario->id,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('citas.index')->with('success', 'La cita fue reprogramada.');
    }

    private function authorizeCita(Request $request, Cita $cita): void
    {
        $user = $request->user();
        $allowed = $user->role === 'admin'
            || ($user->role === 'paciente' && $user->paciente?->id === $cita->paciente_id)
            || ($user->role === 'medico' && $user->medico?->id === $cita->medico_id);
        abort_unless($allowed, 403);
    }
}
