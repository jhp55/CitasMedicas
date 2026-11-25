<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return view('admin.dashboard', [
                'totalUsuarios' => User::count(),
                'totalPacientes' => Paciente::count(),
                'totalMedicos' => Medico::count(),
                'totalCitas' => Cita::count(),
                'citasHoy' => Cita::whereDate('fecha', today())->count(),
                'citasPendientes' => Cita::whereIn('estado', ['pendiente', 'confirmada'])->count(),
                'ultimasCitas' => Cita::with('paciente.user', 'medico.user')->latest('fecha')->latest('hora_inicio')->limit(8)->get(),
            ]);
        }

        if ($user->role === 'medico') {
            abort_unless($user->medico, 403, 'Tu cuenta no tiene un perfil médico asociado. Contacta al administrador.');
            $medicoId = $user->medico->id;

            return view('medico.dashboard', [
                'citasHoy' => Cita::with('paciente.user')->where('medico_id', $medicoId)->whereDate('fecha', today())->orderBy('hora_inicio')->get(),
                'proximas' => Cita::with('paciente.user')->where('medico_id', $medicoId)->whereDate('fecha', '>=', today())->whereIn('estado', ['pendiente', 'confirmada'])->orderBy('fecha')->orderBy('hora_inicio')->limit(6)->get(),
                'totalPacientes' => Cita::where('medico_id', $medicoId)->distinct('paciente_id')->count('paciente_id'),
            ]);
        }

        abort_unless($user->paciente, 403, 'Tu cuenta no tiene un perfil de paciente asociado.');
        $pacienteId = $user->paciente->id;

        return view('paciente.dashboard', [
            'proximas' => Cita::with('medico.user', 'medico.especialidades')->where('paciente_id', $pacienteId)->whereDate('fecha', '>=', today())->whereIn('estado', ['pendiente', 'confirmada'])->orderBy('fecha')->orderBy('hora_inicio')->limit(5)->get(),
            'totalCitas' => Cita::where('paciente_id', $pacienteId)->count(),
        ]);
    }
}
