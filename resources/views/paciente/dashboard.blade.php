<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Panel del paciente</h2></x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded-xl p-6 shadow-sm"><h1 class="text-2xl font-bold">Hola, {{ auth()->user()->name }}</h1><p class="text-gray-600">Desde aquí puedes administrar tus citas y consultar tu información médica.</p></div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('citas.create') }}" class="bg-emerald-700 text-white rounded-xl p-5"><h3 class="font-semibold">Agendar cita</h3><p class="text-sm mt-1 text-emerald-50">Solicita una nueva consulta.</p></a>
            <a href="{{ route('citas.index') }}" class="bg-white rounded-xl p-5 shadow-sm"><h3 class="font-semibold">Mis citas</h3><p class="text-sm text-gray-500 mt-1">Tienes {{ $totalCitas }} citas registradas.</p></a>
            <a href="{{ route('paciente.historial') }}" class="bg-white rounded-xl p-5 shadow-sm"><h3 class="font-semibold">Historial clínico</h3><p class="text-sm text-gray-500 mt-1">Consulta tus atenciones.</p></a>
            <a href="{{ route('paciente.medicamentos') }}" class="bg-white rounded-xl p-5 shadow-sm"><h3 class="font-semibold">Medicamentos</h3><p class="text-sm text-gray-500 mt-1">Consulta tus fórmulas registradas.</p></a>
        </div>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden"><div class="p-5 border-b"><h3 class="font-semibold">Próximas citas</h3></div>
            @forelse($proximas as $cita)<div class="p-4 border-b flex flex-wrap justify-between gap-2"><div><p class="font-medium">{{ $cita->medico->user->name }}</p><p class="text-sm text-gray-500">{{ $cita->medico->especialidades->pluck('nombre')->join(', ') }}</p></div><div class="text-sm text-right">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} · {{ substr($cita->hora_inicio,0,5) }}<p class="text-gray-500">{{ ucfirst($cita->estado) }}</p></div></div>@empty<div class="p-6 text-center text-gray-500">No tienes citas próximas.</div>@endforelse
        </div>
    </div>
</x-app-layout>
