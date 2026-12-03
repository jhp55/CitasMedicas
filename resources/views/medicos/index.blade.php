
<x-app-layout>

    <x-slot name="header"><div><p class="text-sm font-medium text-emerald-700">CitasMedicas / Administración</p><h2 class="text-2xl font-bold text-slate-900">Médicos registrados</h2><p class="mt-1 text-sm text-slate-500">Consulta los profesionales, sus especialidades y datos de contacto.</p></div></x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            @if (session('success'))
                <div class="cm-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())<div class="cm-alert-error">{{ $errors->first() }}</div>@endif

            <div class="mb-5 flex justify-end">
                <a href="{{ route('medicos.create') }}"
                   class="cm-btn-primary">
                    Registrar médico
                </a>
            </div>

            <div class="cm-card overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Nombre</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Correo</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Documento</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Tarjeta profesional</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Especialidades</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Valor consulta</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($medicos as $medico)
                            <tr class="transition hover:bg-slate-50">
                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $medico->user->name }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $medico->user->email }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $medico->tipo_documento }} -
                                    {{ $medico->numero_documento }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $medico->tarjeta_profesional }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    @forelse ($medico->especialidades as $especialidad)
                                        <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm mb-1">
                                            {{ $especialidad->nombre }}
                                        </span>
                                    @empty
                                        Sin especialidades
                                    @endforelse
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle font-semibold text-slate-800">
                                    $ {{ number_format((float) $medico->precio_consulta, 0, ',', '.') }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    <div class="flex gap-3">
                                        <a href="{{ route('medicos.show', $medico) }}"
                                           class="font-medium text-sky-700 hover:text-sky-900">
                                            Ver
                                        </a>

                                        <a href="{{ route('medicos.edit', $medico) }}"
                                           class="font-medium text-amber-700 hover:text-amber-900">
                                            Editar
                                        </a>

                                        <form action="{{ route('medicos.destroy', $medico) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Deseas eliminar este médico?')">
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
                                <td colspan="7" class="p-4 text-center text-gray-500">
                                    No hay médicos registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 p-4">{{ $medicos->links() }}</div>

        </div>
    </div>

</x-app-layout>
