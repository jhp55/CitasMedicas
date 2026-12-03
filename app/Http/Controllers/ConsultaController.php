<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\HistoriaClinica;
use App\Models\FormulaMedica;
use App\Models\DetalleFormulaMedica;
use App\Models\Medicamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    public function create(Cita $cita)
    {
        abort_unless(auth()->user()->role === 'medico' && auth()->user()->medico?->id === $cita->medico_id, 403);
        $cita->load('paciente.user', 'historiaClinica.formulaMedica.detalles');
        abort_unless(in_array($cita->estado, ['pendiente', 'confirmada']) || $cita->historiaClinica, 422, 'La cita no se encuentra disponible para atención.');
        $medicamentos = Medicamento::orderBy('nombre')->get();
        $existingDetails = $cita->historiaClinica?->formulaMedica?->detalles ?? collect();
        $instrucciones = $cita->historiaClinica?->formulaMedica?->instrucciones ?? '';

        return view('medico.consulta', compact('cita', 'medicamentos', 'existingDetails', 'instrucciones'));
    }

    public function store(Request $request, Cita $cita)
    {
        abort_unless($request->user()->role === 'medico' && $request->user()->medico?->id === $cita->medico_id, 403);
        abort_unless(in_array($cita->estado, ['pendiente', 'confirmada']) || $cita->historiaClinica()->exists(), 422);

        $medicamentosEnviados = collect($request->input('medicamentos', []))
            ->filter(fn ($item) => !empty($item['medicamento_id']))
            ->values()
            ->all();
        $request->merge(['medicamentos' => $medicamentosEnviados]);

        $data = $request->validate([
            'diagnostico' => ['required', 'string', 'max:5000'],
            'observaciones' => ['nullable', 'string', 'max:5000'],
            'tratamiento' => ['nullable', 'string', 'max:5000'],
            'instrucciones' => ['nullable', 'string', 'max:3000'],
            'medicamentos' => ['nullable', 'array', 'max:3'],
            'medicamentos.*.medicamento_id' => ['required', 'exists:medicamentos,id'],
            'medicamentos.*.dosis' => ['required', 'string', 'max:100'],
            'medicamentos.*.frecuencia' => ['required', 'string', 'max:100'],
            'medicamentos.*.duracion' => ['required', 'string', 'max:100'],
            'medicamentos.*.cantidad' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        DB::transaction(function () use ($data, $cita) {
            $historia = HistoriaClinica::updateOrCreate(
                ['cita_id' => $cita->id],
                [
                    'diagnostico' => $data['diagnostico'],
                    'observaciones' => $data['observaciones'] ?? null,
                    'tratamiento' => $data['tratamiento'] ?? null,
                ]
            );

            $formula = FormulaMedica::updateOrCreate(
                ['historia_clinica_id' => $historia->id],
                ['instrucciones' => $data['instrucciones'] ?? null]
            );

            $formula->detalles()->delete();
            foreach ($data['medicamentos'] ?? [] as $item) {
                DetalleFormulaMedica::create([
                    'formula_medica_id' => $formula->id,
                    'medicamento_id' => $item['medicamento_id'],
                    'dosis' => $item['dosis'],
                    'frecuencia' => $item['frecuencia'],
                    'duracion' => $item['duracion'],
                    'cantidad' => $item['cantidad'],
                ]);
            }

            $cita->update(['estado' => 'completada']);
        });

        return redirect()->route('citas.index')->with('success', 'Consulta e historia clínica guardadas correctamente.');
    }
}
