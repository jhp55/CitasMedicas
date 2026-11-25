<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalle de cita</h2></x-slot>
    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-sm p-6 space-y-3">
            <p><strong>Paciente:</strong> {{ $cita->paciente->user->name }}</p>
            <p><strong>Médico:</strong> {{ $cita->medico->user->name }}</p>
            <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</p>
            <p><strong>Hora:</strong> {{ substr($cita->hora_inicio,0,5) }} - {{ substr($cita->hora_fin,0,5) }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($cita->estado) }}</p>
            <p><strong>Motivo:</strong> {{ $cita->motivo ?: 'No especificado' }}</p>
            @if($cita->historiaClinica)<hr><h3 class="font-semibold">Historia clínica</h3><p><strong>Diagnóstico:</strong> {{ $cita->historiaClinica->diagnostico }}</p><p><strong>Observaciones:</strong> {{ $cita->historiaClinica->observaciones }}</p><p><strong>Tratamiento:</strong> {{ $cita->historiaClinica->tratamiento }}</p>@endif
            <a href="{{ route('citas.index') }}" class="inline-block text-emerald-700 mt-3">Volver</a>
        </div>
    </div>
</x-app-layout>
