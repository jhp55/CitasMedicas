
<x-app-layout>

    <x-slot name="header"><div><p class="text-sm font-medium text-emerald-700">CitasMedicas / Administración</p><h2 class="text-2xl font-bold text-slate-900">Pacientes registrados</h2><p class="mt-1 text-sm text-slate-500">Administra los datos y perfiles de los pacientes.</p></div></x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            @if (session('success'))
                <div class="cm-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())<div class="cm-alert-error">{{ $errors->first() }}</div>@endif

            <div class="mb-5 flex justify-end">
                <a href="{{ route('pacientes.create') }}"
                   class="cm-btn-primary">
                    Registrar paciente
                </a>
            </div>

            <div class="cm-card overflow-x-auto">

                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Nombre</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Correo</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Documento</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Teléfono</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pacientes as $paciente)
                            <tr class="transition hover:bg-slate-50">
                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $paciente->user->name }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $paciente->user->email }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $paciente->tipo_documento }} -
                                    {{ $paciente->numero_documento }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $paciente->telefono ?? 'No registrado' }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    <div class="flex gap-3">

                                        <a href="{{ route('pacientes.show', $paciente) }}"
                                           class="font-medium text-sky-700 hover:text-sky-900">
                                            Ver
                                        </a>

                                        <a href="{{ route('pacientes.edit', $paciente) }}"
                                           class="font-medium text-amber-700 hover:text-amber-900">
                                            Editar
                                        </a>

                                        <form action="{{ route('pacientes.destroy', $paciente) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Deseas eliminar este paciente?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-medium text-rose-700 hover:text-rose-900">
                                                Eliminar
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="transition hover:bg-slate-50">
                                <td colspan="5" class="p-4 text-center text-gray-500">
                                    No hay pacientes registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
                <div class="border-t border-slate-100 p-4">{{ $pacientes->links() }}</div>
        </div>
    </div>

</x-app-layout>
