<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Mi agenda médica</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>@endif
        <div class="bg-white rounded-xl shadow-sm overflow-hidden"><div class="p-5 border-b"><h1 class="text-xl font-semibold">Citas asignadas</h1></div>
        <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-gray-50 text-left"><tr><th class="p-3">Fecha</th><th class="p-3">Hora</th><th class="p-3">Paciente</th><th class="p-3">Motivo</th><th class="p-3">Estado</th><th class="p-3">Acciones</th></tr></thead><tbody>
        @forelse($citas as $cita)<tr class="border-t"><td class="p-3">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</td><td class="p-3">{{ substr($cita->hora_inicio,0,5) }} - {{ substr($cita->hora_fin,0,5) }}</td><td class="p-3">{{ $cita->paciente->user->name }}</td><td class="p-3">{{ $cita->motivo ?: '—' }}</td><td class="p-3">{{ ucfirst($cita->estado) }}</td><td class="p-3 whitespace-nowrap">@if(in_array($cita->estado,['pendiente','confirmada']) || $cita->historiaClinica)<a class="text-emerald-700 mr-3" href="{{ route('medico.consulta.create',$cita) }}">Atender / Historia clínica</a>@if($cita->estado === 'pendiente')<form class="inline mr-2" method="POST" action="{{ route('citas.confirmar',$cita) }}">@csrf<button class="text-blue-700">Confirmar</button></form>@endif<form class="inline" method="POST" action="{{ route('citas.cancelar',$cita) }}">@csrf<button class="text-red-600" onclick="return confirm('¿Cancelar esta cita?')">Cancelar</button></form>@else <span class="text-gray-400">Sin acciones</span>@endif</td></tr>
        @empty<tr><td colspan="6" class="p-6 text-center text-gray-500">No tienes citas asignadas.</td></tr>@endforelse
        </tbody></table></div><div class="p-4">{{ $citas->links() }}</div></div>
    </div>
</x-app-layout>
