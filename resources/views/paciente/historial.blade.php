<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Mi historial clínico</h2></x-slot>
    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @forelse($historias as $historia)
            <article class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between flex-wrap gap-2"><h3 class="font-semibold text-lg">Consulta del {{ \Carbon\Carbon::parse($historia->cita->fecha)->format('d/m/Y') }}</h3><span class="text-sm text-gray-500">Dr./Dra. {{ $historia->cita->medico->user->name }}</span></div>
                <div class="mt-4 space-y-3 text-sm"><div><strong>Diagnóstico:</strong><p class="text-gray-700 whitespace-pre-line">{{ $historia->diagnostico }}</p></div><div><strong>Observaciones:</strong><p class="text-gray-700 whitespace-pre-line">{{ $historia->observaciones ?: 'Sin observaciones registradas.' }}</p></div><div><strong>Tratamiento y recomendaciones:</strong><p class="text-gray-700 whitespace-pre-line">{{ $historia->tratamiento ?: 'No se registraron recomendaciones.' }}</p></div></div>
            </article>
        @empty<div class="bg-white rounded-xl p-8 text-center text-gray-500">Todavía no tienes consultas registradas en tu historial.</div>@endforelse
    </div>
</x-app-layout>
