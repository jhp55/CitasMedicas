<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel del médico</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded-xl p-6 shadow-sm"><h1 class="text-2xl font-bold">Hola, Dr./Dra. {{ auth()->user()->name }}</h1><p class="text-gray-600">Aquí puedes revisar tu agenda y atender las citas asignadas.</p></div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-5 shadow-sm"><p class="text-sm text-gray-500">Citas de hoy</p><p class="text-3xl font-bold text-emerald-700">{{ $citasHoy->count() }}</p></div>
            <div class="bg-white rounded-xl p-5 shadow-sm"><p class="text-sm text-gray-500">Pacientes atendidos/registrados</p><p class="text-3xl font-bold text-emerald-700">{{ $totalPacientes }}</p></div>
            <div class="bg-white rounded-xl p-5 shadow-sm"><p class="text-sm text-gray-500">Próximas citas</p><p class="text-3xl font-bold text-emerald-700">{{ $proximas->count() }}</p></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b flex justify-between"><h3 class="font-semibold">Agenda de hoy</h3><a class="text-emerald-700" href="{{ route('citas.index') }}">Ver agenda completa</a></div>
            <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-gray-50 text-left"><tr><th class="p-3">Hora</th><th class="p-3">Paciente</th><th class="p-3">Motivo</th><th class="p-3">Estado</th><th class="p-3">Acción</th></tr></thead><tbody>
            @forelse($citasHoy as $cita)<tr class="border-t"><td class="p-3">{{ substr($cita->hora_inicio,0,5) }}</td><td class="p-3">{{ $cita->paciente->user->name }}</td><td class="p-3">{{ $cita->motivo ?: '—' }}</td><td class="p-3">{{ ucfirst($cita->estado) }}</td><td class="p-3">@if(in_array($cita->estado,['pendiente','confirmada']))<a class="text-emerald-700 font-medium" href="{{ route('medico.consulta.create',$cita) }}">Atender consulta</a>@else <span class="text-gray-400">Finalizada</span>@endif</td></tr>
            @empty<tr><td colspan="5" class="p-5 text-center text-gray-500">No tienes citas para hoy.</td></tr>@endforelse
            </tbody></table></div>
        </div>
    </div>
</x-app-layout>
