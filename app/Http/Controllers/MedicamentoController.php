<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index()
    {
        $medicamentos = Medicamento::orderBy('nombre')->paginate(20);
        return view('medicamentos.index', compact('medicamentos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'presentacion' => ['nullable', 'string', 'max:255'],
        ]);
        Medicamento::create($data);
        return redirect()->route('medicamentos.index')->with('success', 'Medicamento agregado al catálogo.');
    }

    public function destroy(Medicamento $medicamento)
    {
        if ($medicamento->detallesFormula()->exists()) {
            return back()->withErrors(['medicamento' => 'No se puede eliminar: ya está asociado a fórmulas médicas.']);
        }
        $medicamento->delete();
        return back()->with('success', 'Medicamento eliminado del catálogo.');
    }
}
