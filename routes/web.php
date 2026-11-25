<?php

use App\Http\Controllers\CitaController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\HistoriaClinica;
use App\Models\Cita;

Route::get('/', fn () => view('welcome'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Funciones comunes de citas: el controlador filtra y autoriza según el rol.
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::get('/citas/{cita}', [CitaController::class, 'show'])->name('citas.show');
    Route::post('/citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->name('citas.cancelar');
    Route::post('/citas/{cita}/confirmar', [CitaController::class, 'confirmar'])->middleware('role:medico')->name('citas.confirmar');

    // Pacientes: cada paciente solamente administra sus propias citas e historia.
    Route::middleware('role:paciente')->group(function () {
        Route::get('/mis-citas/agendar', [CitaController::class, 'create'])->name('citas.create');
        Route::post('/mis-citas', [CitaController::class, 'store'])->name('citas.store');
        Route::patch('/mis-citas/{cita}/reprogramar', [CitaController::class, 'reprogramar'])->name('citas.reprogramar');

        Route::get('/mi-historial', function () {
            $historias = HistoriaClinica::with('cita.medico.user', 'formulaMedica.detalles.medicamento')
                ->whereHas('cita', fn ($q) => $q->where('paciente_id', auth()->user()->paciente->id))
                ->latest()->get();
            return view('paciente.historial', compact('historias'));
        })->name('paciente.historial');

        Route::get('/mis-medicamentos', function () {
            $citas = Cita::with('historiaClinica.formulaMedica.detalles.medicamento')
                ->where('paciente_id', auth()->user()->paciente->id)
                ->whereHas('historiaClinica.formulaMedica')->latest('fecha')->get();
            return view('paciente.medicamentos', compact('citas'));
        })->name('paciente.medicamentos');
    });

    // Médicos: agenda propia y registro de consulta únicamente sobre sus citas.
    Route::middleware('role:medico')->group(function () {
        Route::get('/agenda/{cita}/consulta', [ConsultaController::class, 'create'])->name('medico.consulta.create');
        Route::post('/agenda/{cita}/consulta', [ConsultaController::class, 'store'])->name('medico.consulta.store');
    });

    // Administración general: no se permite que pacientes o médicos creen cuentas privilegiadas.
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/panel', [DashboardController::class, 'index'])->name('admin.panel');
        Route::resource('pacientes', PacienteController::class);
        Route::resource('medicos', MedicoController::class);
        Route::resource('especialidades', EspecialidadController::class);
        Route::resource('horarios', HorarioController::class);
        Route::get('/medicamentos', [MedicamentoController::class, 'index'])->name('medicamentos.index');
        Route::post('/medicamentos', [MedicamentoController::class, 'store'])->name('medicamentos.store');
        Route::delete('/medicamentos/{medicamento}', [MedicamentoController::class, 'destroy'])->name('medicamentos.destroy');
    });
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');
require __DIR__.'/auth.php';
