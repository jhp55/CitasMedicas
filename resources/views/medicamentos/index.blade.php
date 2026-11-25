<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Catálogo de medicamentos</h2></x-slot>
    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-5">
        @if(session('success'))<div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('medicamentos.store') }}" class="bg-white rounded-xl p-5 shadow-sm space-y-3">@csrf
            <h3 class="font-semibold">Agregar medicamento al catálogo</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3"><input name="nombre" required placeholder="Nombre" class="rounded-md border-gray-300"><input name="presentacion" placeholder="Presentación" class="rounded-md border-gray-300"><input name="descripcion" placeholder="Descripción opcional" class="rounded-md border-gray-300"></div>
            <button class="bg-emerald-700 text-white rounded-md px-4 py-2">Guardar medicamento</button>
        </form>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden"><table class="w-full text-sm"><thead class="bg-gray-50 text-left"><tr><th class="p-3">Nombre</th><th class="p-3">Presentación</th><th class="p-3">Descripción</th><th class="p-3">Acción</th></tr></thead><tbody>
        @forelse($medicamentos as $med)<tr class="border-t"><td class="p-3">{{ $med->nombre }}</td><td class="p-3">{{ $med->presentacion ?: '—' }}</td><td class="p-3">{{ $med->descripcion ?: '—' }}</td><td class="p-3"><form method="POST" action="{{ route('medicamentos.destroy',$med) }}">@csrf @method('DELETE')<button onclick="return confirm('¿Eliminar del catálogo?')" class="text-red-600">Eliminar</button></form></td></tr>@empty<tr><td colspan="4" class="p-5 text-center text-gray-500">Catálogo vacío.</td></tr>@endforelse
        </tbody></table><div class="p-4">{{ $medicamentos->links() }}</div></div>
    </div>
</x-app-layout>
