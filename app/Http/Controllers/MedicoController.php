<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Medico;
use App\Models\User;
use App\Models\Especialidad;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MedicoController extends Controller
{
    public function index()
    {
        $medicos = Medico::with('user', 'especialidades')->orderByDesc('created_at')->paginate(15);

        return view('medicos.index', compact('medicos'));
    }

    public function create()
    {
        $especialidades = Especialidad::all();

        return view('medicos.create', compact('especialidades'));
    }

    public function store(Request $request)
    {
        $request->merge(['precio_consulta' => preg_replace('/\D/', '', (string) $request->input('precio_consulta'))]);
        $validated = $request->validate([
            'name' => ['required','string','min:3','max:120','regex:/^[\pL\pM\s\'.-]+$/u'],
            'email' => ['required','email:rfc','max:255','unique:users,email'],
            'password' => ['required','confirmed','min:8','max:64'],
            'tipo_documento' => ['required','in:CC,CE,Pasaporte'],
            'numero_documento' => ['required','string','min:5','max:20','regex:/^[A-Za-z0-9-]+$/','unique:medicos,numero_documento'],
            'telefono' => ['nullable','regex:/^[0-9]{7,10}$/'],
            'tarjeta_profesional' => ['required','string','min:3','max:50','unique:medicos,tarjeta_profesional'],
            'precio_consulta' => ['required','integer','min:0','max:99999999'],
            'especialidades' => ['required','array','min:1'],
            'especialidades.*' => ['integer','distinct','exists:especialidades,id'],
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->role = 'medico';
            $user->save();

            $medico = Medico::create([
                'user_id' => $user->id,
                'tipo_documento' => $request->tipo_documento,
                'numero_documento' => $request->numero_documento,
                'telefono' => $request->telefono,
                'tarjeta_profesional' => $request->tarjeta_profesional,
                'precio_consulta' => $request->precio_consulta,
            ]);

            $medico->especialidades()->sync($request->especialidades);
        });

        return redirect()->route('medicos.index')
            ->with('success', 'Médico registrado correctamente.');
    }

    public function show(Medico $medico)
    {
        $medico->load('user', 'especialidades', 'horarios', 'citas');

        return view('medicos.show', compact('medico'));
    }

    public function edit(Medico $medico)
    {
        $medico->load('user');
        $especialidades = Especialidad::all();

        return view('medicos.edit', compact('medico', 'especialidades'));
    }

    public function update(Request $request, Medico $medico)
    {
        $request->merge(['precio_consulta' => preg_replace('/\D/', '', (string) $request->input('precio_consulta'))]);
        $request->validate([
            'name' => ['required','string','min:3','max:120','regex:/^[\pL\pM\s\'.-]+$/u'],
            'email' => ['required','email:rfc','max:255','unique:users,email,' . $medico->user_id],
            'tipo_documento' => ['required','in:CC,CE,Pasaporte'],
            'numero_documento' => ['required','string','min:5','max:20','regex:/^[A-Za-z0-9-]+$/','unique:medicos,numero_documento,' . $medico->id],
            'telefono' => ['nullable','regex:/^[0-9]{7,10}$/'],
            'tarjeta_profesional' => ['required','string','min:3','max:50','unique:medicos,tarjeta_profesional,' . $medico->id],
            'precio_consulta' => ['required','integer','min:0','max:99999999'],
            'especialidades' => ['required','array','min:1'],
            'especialidades.*' => ['integer','distinct','exists:especialidades,id'],
        ]);

        $medico->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $medico->update($request->only([
            'tipo_documento', 'numero_documento', 'telefono',
            'tarjeta_profesional', 'precio_consulta'
        ]));

        $medico->especialidades()->sync($request->especialidades);

        return redirect()->route('medicos.index')
            ->with('success', 'Médico actualizado correctamente.');
    }

    public function destroy(Medico $medico)
    {
        if ($medico->citas()->exists() || $medico->horarios()->exists()) {
            return back()->withErrors(['medico' => 'No se puede eliminar este médico porque tiene citas u horarios registrados.']);
        }

        $medico->delete();

        return redirect()->route('medicos.index')
            ->with('success', 'Médico eliminado correctamente.');
    }
}
