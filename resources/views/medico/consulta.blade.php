<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Registrar consulta</h2></x-slot>
    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-5">
        <div class="bg-white p-5 rounded-xl shadow-sm">
            <h1 class="text-xl font-bold">Paciente: {{ $cita->paciente->user->name }}</h1>
            <p class="text-sm text-gray-600">Fecha: {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} · Hora: {{ substr($cita->hora_inicio,0,5) }}</p>
            <p class="text-sm text-gray-600 mt-1">Motivo: {{ $cita->motivo ?: 'No especificado' }}</p>
        </div>
        <form method="POST" action="{{ route('medico.consulta.store',$cita) }}" class="bg-white p-6 rounded-xl shadow-sm space-y-5">
            @csrf
            <div><h2 class="font-semibold text-lg">Historia clínica</h2><p class="text-xs text-gray-500">Registra únicamente información correspondiente a la atención realizada.</p></div>
            <div><label class="block text-sm font-medium mb-1">Diagnóstico *</label><textarea name="diagnostico" rows="3" required class="w-full rounded-md border-gray-300">{{ old('diagnostico', $cita->historiaClinica->diagnostico ?? '') }}</textarea>@error('diagnostico')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
            <div><label class="block text-sm font-medium mb-1">Observaciones</label><textarea name="observaciones" rows="3" class="w-full rounded-md border-gray-300">{{ old('observaciones', $cita->historiaClinica->observaciones ?? '') }}</textarea></div>
            <div><label class="block text-sm font-medium mb-1">Tratamiento / recomendaciones</label><textarea name="tratamiento" rows="3" class="w-full rounded-md border-gray-300">{{ old('tratamiento', $cita->historiaClinica->tratamiento ?? '') }}</textarea></div>
            <hr>
            <div><h2 class="font-semibold text-lg">Medicamentos formulados</h2><p class="text-xs text-gray-500">Puedes agregar hasta tres medicamentos por consulta en este prototipo.</p></div>
            @for($i=0;$i<3;$i++)
                @php($detalleExistente = $existingDetails[$i] ?? null)
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3 p-3 bg-gray-50 rounded-lg">
                    <div class="md:col-span-2"><label class="block text-xs font-medium mb-1">Medicamento</label><select name="medicamentos[{{ $i }}][medicamento_id]" class="w-full rounded-md border-gray-300 text-sm"><option value="">No agregar</option>@foreach($medicamentos as $med)<option value="{{ $med->id }}" @selected((old("medicamentos.$i.medicamento_id", $detalleExistente?->medicamento_id)==$med->id))>{{ $med->nombre }}</option>@endforeach</select></div>
                    <div><label class="block text-xs font-medium mb-1">Dosis</label><input name="medicamentos[{{ $i }}][dosis]" value="{{ old("medicamentos.$i.dosis", $detalleExistente?->dosis) }}" class="w-full rounded-md border-gray-300 text-sm" placeholder="Ej. 500 mg"></div>
                    <div><label class="block text-xs font-medium mb-1">Frecuencia</label><input name="medicamentos[{{ $i }}][frecuencia]" value="{{ old("medicamentos.$i.frecuencia", $detalleExistente?->frecuencia) }}" class="w-full rounded-md border-gray-300 text-sm" placeholder="Ej. Cada 8 h"></div>
                    <div><label class="block text-xs font-medium mb-1">Duración</label><input name="medicamentos[{{ $i }}][duracion]" value="{{ old("medicamentos.$i.duracion", $detalleExistente?->duracion) }}" class="w-full rounded-md border-gray-300 text-sm" placeholder="Ej. 5 días"></div>
                    <div><label class="block text-xs font-medium mb-1">Cantidad</label><input type="number" min="1" name="medicamentos[{{ $i }}][cantidad]" value="{{ old("medicamentos.$i.cantidad", $detalleExistente?->cantidad) }}" class="w-full rounded-md border-gray-300 text-sm"></div>
                </div>
            @endfor
            <div><label class="block text-sm font-medium mb-1">Instrucciones generales de la fórmula</label><textarea name="instrucciones" rows="2" class="w-full rounded-md border-gray-300">{{ old('instrucciones', $instrucciones) }}</textarea></div>
            <div class="flex gap-3"><button class="bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-2 rounded-md">Guardar consulta y finalizar cita</button><a href="{{ route('citas.index') }}" class="px-5 py-2 text-gray-600">Volver</a></div>
        </form>
    </div>
</x-app-layout>
