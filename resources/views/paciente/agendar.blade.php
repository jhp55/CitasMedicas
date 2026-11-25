<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Agendar cita médica</h2></x-slot>
    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <p class="text-sm text-gray-600 mb-5">Selecciona el profesional, la fecha y la hora. Cada cita tiene una duración de 30 minutos y debe estar dentro del horario configurado por el administrador.</p>
            <form method="POST" action="{{ route('citas.store') }}" class="space-y-4">@csrf
                <div><label class="block text-sm font-medium mb-1">Médico</label><select name="medico_id" required class="w-full rounded-md border-gray-300"><option value="">Selecciona un médico</option>@foreach($medicos as $medico)<option value="{{ $medico->id }}" @selected(old('medico_id')==$medico->id)>{{ $medico->user->name }} — {{ $medico->especialidades->pluck('nombre')->join(', ') }}</option>@endforeach</select>@error('medico_id')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium mb-1">Fecha</label><input type="date" min="{{ now()->toDateString() }}" name="fecha" value="{{ old('fecha') }}" required class="w-full rounded-md border-gray-300">@error('fecha')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium mb-1">Hora de inicio</label><input type="time" name="hora_inicio" value="{{ old('hora_inicio') }}" required class="w-full rounded-md border-gray-300">@error('hora_inicio')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium mb-1">Motivo de consulta</label><textarea name="motivo" rows="3" class="w-full rounded-md border-gray-300">{{ old('motivo') }}</textarea></div>
                <div class="flex gap-3"><button class="bg-emerald-700 text-white px-5 py-2 rounded-md">Solicitar cita</button><a href="{{ route('citas.index') }}" class="px-4 py-2 text-gray-600">Cancelar</a></div>
            </form>
        </div>
    </div>
</x-app-layout>
