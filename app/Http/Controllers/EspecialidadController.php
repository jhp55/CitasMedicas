<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Especialidad;

class EspecialidadController extends Controller
{
      public function index()
    {
        $especialidades = Especialidad::orderBy('nombre')->paginate(15);

        return view('especialidades.index', compact('especialidades'));
    }

    public function create()
    {
        return view('especialidades.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required','string','min:3','max:100','regex:/^[\pL\pM0-9\s&().-]+$/u','unique:especialidades,nombre'],
            'descripcion' => ['nullable','string','max:1000']
        ]);

        Especialidad::create($data);

        return redirect()->route('especialidades.index')
            ->with('success', 'Especialidad registrada correctamente.');
    }

    public function show(Especialidad $especialidad)
    {
        return view('especialidades.show', compact('especialidad'));
    }

    public function edit(Especialidad $especialidad)
    {
        return view('especialidades.edit', compact('especialidad'));
    }

    public function update(Request $request, Especialidad $especialidad)
    {
        $data = $request->validate([
            'nombre' => ['required','string','min:3','max:100','regex:/^[\pL\pM0-9\s&().-]+$/u','unique:especialidades,nombre,' . $especialidad->id],
            'descripcion' => ['nullable','string','max:1000']
        ]);

        $especialidad->update($data);

        return redirect()->route('especialidades.index')
            ->with('success', 'Especialidad actualizada correctamente.');
    }

    public function destroy(Especialidad $especialidad)
    {
        if ($especialidad->medicos()->exists()) {
            return back()->withErrors(['especialidad' => 'No se puede eliminar porque está asignada a uno o más médicos.']);
        }

        $especialidad->delete();

        return redirect()->route('especialidades.index')
            ->with('success', 'Especialidad eliminada correctamente.');
    }
}
