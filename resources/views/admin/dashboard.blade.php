<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel de superadministrador</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h1 class="text-2xl font-bold text-gray-900">Bienvenido a CitasMedicas</h1>
            <p class="text-gray-600 mt-1">Resumen general de la plataforma.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
            @foreach ([['Usuarios', $totalUsuarios, 'users'], ['Pacientes', $totalPacientes, 'user'], ['Médicos', $totalMedicos, 'user-round'], ['Citas totales', $totalCitas, 'calendar'], ['Citas de hoy', $citasHoy, 'calendar-check']] as [$label, $value, $icon])
                <div class="bg-white p-5 rounded-xl shadow-sm">
                    <p class="text-sm text-gray-500">{{ $label }}</p><p class="text-3xl font-bold text-emerald-700 mt-2">{{ $value }}</p>
                </div>
            @endforeach
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('medicos.index') }}" class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md"><h3 class="font-semibold text-lg">Gestionar médicos</h3><p class="text-sm text-gray-500 mt-1">Crear, consultar y actualizar profesionales.</p></a>
            <a href="{{ route('pacientes.index') }}" class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md"><h3 class="font-semibold text-lg">Gestionar pacientes</h3><p class="text-sm text-gray-500 mt-1">Consultar los pacientes registrados.</p></a>
            <a href="{{ route('especialidades.index') }}" class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md"><h3 class="font-semibold text-lg">Especialidades</h3><p class="text-sm text-gray-500 mt-1">Administrar las especialidades médicas.</p></a>
            <a href="{{ route('horarios.index') }}" class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md"><h3 class="font-semibold text-lg">Horarios médicos</h3><p class="text-sm text-gray-500 mt-1">Configurar la disponibilidad de cada médico.</p></a>
            <a href="{{ route('medicamentos.index') }}" class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md"><h3 class="font-semibold text-lg">Catálogo de medicamentos</h3><p class="text-sm text-gray-500 mt-1">Administrar opciones para las fórmulas.</p></a>
            <a href="{{ route('citas.index') }}" class="bg-white rounded-xl p-5 shadow-sm hover:shadow-md"><h3 class="font-semibold text-lg">Todas las citas</h3><p class="text-sm text-gray-500 mt-1">Consultar citas y sus estados.</p></a>
        </div>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b"><h3 class="font-semibold">Citas recientes</h3></div>
            <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-gray-50 text-left"><tr><th class="p-3">Paciente</th><th class="p-3">Médico</th><th class="p-3">Fecha</th><th class="p-3">Hora</th><th class="p-3">Estado</th></tr></thead><tbody>
            @forelse($ultimasCitas as $cita)<tr class="border-t"><td class="p-3">{{ $cita->paciente->user->name ?? '—' }}</td><td class="p-3">{{ $cita->medico->user->name ?? '—' }}</td><td class="p-3">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</td><td class="p-3">{{ substr($cita->hora_inicio,0,5) }}</td><td class="p-3">{{ ucfirst($cita->estado) }}</td></tr>
            @empty<tr><td colspan="5" class="p-5 text-center text-gray-500">Todavía no hay citas.</td></tr>@endforelse
            </tbody></table></div>
        </div>
    </div>
</x-app-layout>
