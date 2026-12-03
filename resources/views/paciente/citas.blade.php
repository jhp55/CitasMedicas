<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis citas médicas</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('success'))<div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>@endif
        <div class="flex justify-end"><a href="{{ route('citas.create') }}" class="bg-emerald-700 text-white px-4 py-2 rounded-md">+ Agendar cita</a></div>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden"><div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-gray-50 text-left"><tr><th class="p-3">Fecha</th><th class="p-3">Hora</th><th class="p-3">Médico</th><th class="p-3">Especialidad</th><th class="p-3">Motivo</th><th class="p-3">Estado</th><th class="p-3">Acciones</th></tr></thead><tbody>
        @forelse($citas as $cita)<tr class="border-t align-top"><td class="p-3">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</td><td class="p-3">{{ substr($cita->hora_inicio,0,5) }}</td><td class="p-3">{{ $cita->medico->user->name }}</td><td class="p-3">{{ $cita->medico->especialidades->pluck('nombre')->join(', ') ?: '—' }}</td><td class="p-3">{{ $cita->motivo ?: '—' }}</td><td class="p-3">{{ ucfirst($cita->estado) }}</td><td class="p-3 min-w-64">@if(in_array($cita->estado,['pendiente','confirmada']) && \Carbon\Carbon::parse($cita->fecha)->isFuture())
            <details><summary class="cursor-pointer text-emerald-700">Reprogramar</summary><form method="POST" action="{{ route('citas.reprogramar',$cita) }}" class="mt-2 space-y-2">@csrf @method('PATCH')<input type="date" name="fecha" min="{{ now()->toDateString() }}" required class="w-full rounded border-gray-300"><input type="time" name="hora_inicio" step="1800" required class="w-full rounded border-gray-300"><button class="text-sm bg-emerald-700 text-white px-3 py-1 rounded">Guardar cambio</button></form></details>
            <form method="POST" action="{{ route('citas.cancelar',$cita) }}" class="mt-2">@csrf<button onclick="return confirm('¿Deseas cancelar esta cita?')" class="text-red-600">Cancelar cita</button></form>
        @elseif($cita->historiaClinica)<a class="text-emerald-700" href="{{ route('paciente.historial') }}">Ver consulta</a>@else<span class="text-gray-400">—</span>@endif</td></tr>
        @empty<tr><td colspan="7" class="p-6 text-center text-gray-500">Aún no tienes citas registradas.</td></tr>@endforelse
        </tbody></table></div><div class="p-4">{{ $citas->links() }}</div></div>
    </div>
</x-app-layout>
