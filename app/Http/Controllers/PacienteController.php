<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Paciente;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PacienteController extends Controller
{
     public function index()
    {
        $pacientes = Paciente::with('user')->orderByDesc('created_at')->paginate(15);

        return view('pacientes.index', compact('pacientes'));

    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required','string','min:3','max:120','regex:/^[\pL\pM\s\'.-]+$/u'],
            'email' => ['required','email:rfc','max:255','unique:users,email'],
            'password' => ['required','confirmed','min:8','max:64'],
            'tipo_documento' => ['required','in:CC,TI,CE,Pasaporte'],
            'numero_documento' => ['required','string','min:5','max:20','regex:/^[A-Za-z0-9-]+$/','unique:pacientes,numero_documento'],
            'telefono' => ['nullable','regex:/^[0-9]{7,10}$/'],
            'fecha_nacimiento' => ['nullable','date','before:today'],
            'genero' => ['nullable','in:Masculino,Femenino,Otro'],
            'direccion' => ['nullable','string','max:255']
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->role = 'paciente';
            $user->save();

            Paciente::create([
                'user_id' => $user->id,
                'tipo_documento' => $request->tipo_documento,
                'numero_documento' => $request->numero_documento,
                'telefono' => $request->telefono,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'genero' => $request->genero,
                'direccion' => $request->direccion,
            ]);
        });

        return redirect()->route('pacientes.index')
            ->with('success', 'Paciente registrado correctamente.');
    }

    public function show(Paciente $paciente)
    {
        $paciente->load('user', 'citas');

        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente)
    {
        $paciente->load('user');

        return view('pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente)
    {
        $request->validate([
            'name' => ['required','string','min:3','max:120','regex:/^[\pL\pM\s\'.-]+$/u'],
            'email' => ['required','email:rfc','max:255','unique:users,email,' . $paciente->user_id],
            'tipo_documento' => ['required','in:CC,TI,CE,Pasaporte'],
            'numero_documento' => ['required','string','min:5','max:20','regex:/^[A-Za-z0-9-]+$/','unique:pacientes,numero_documento,' . $paciente->id],
            'telefono' => ['nullable','regex:/^[0-9]{7,10}$/'],
            'fecha_nacimiento' => ['nullable','date','before:today'],
            'genero' => ['nullable','in:Masculino,Femenino,Otro'],
            'direccion' => ['nullable','string','max:255']
        ]);

        $paciente->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $paciente->update($request->only([
            'tipo_documento', 'numero_documento', 'telefono',
            'fecha_nacimiento', 'genero', 'direccion'
        ]));

        return redirect()->route('pacientes.index')
            ->with('success', 'Paciente actualizado correctamente.');
    }

    public function destroy(Paciente $paciente)
    {
        if ($paciente->citas()->exists()) {
            return back()->withErrors(['paciente' => 'No se puede eliminar este paciente porque tiene citas registradas.']);
        }

        $paciente->delete();

        return redirect()->route('pacientes.index')
            ->with('success', 'Paciente eliminado correctamente.');
    }
}
