<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis medicamentos formulados</h2></x-slot>
    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @php($hayMedicamentos = false)
        @foreach($citas as $cita)
            @foreach(($cita->historiaClinica->formulaMedica->detalles ?? []) as $detalle)
                @php($hayMedicamentos = true)
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <div class="flex justify-between flex-wrap gap-2"><h3 class="font-semibold">{{ $detalle->medicamento->nombre }}</h3><span class="text-sm text-gray-500">Consulta {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</span></div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3 text-sm"><div><span class="text-gray-500">Dosis</span><p>{{ $detalle->dosis }}</p></div><div><span class="text-gray-500">Frecuencia</span><p>{{ $detalle->frecuencia }}</p></div><div><span class="text-gray-500">Duración</span><p>{{ $detalle->duracion }}</p></div><div><span class="text-gray-500">Cantidad</span><p>{{ $detalle->cantidad }}</p></div></div>
                </div>
            @endforeach
        @endforeach
        @if(!$hayMedicamentos)<div class="bg-white rounded-xl p-8 text-center text-gray-500">No tienes medicamentos formulados registrados.</div>@endif
    </div>
</x-app-layout>
