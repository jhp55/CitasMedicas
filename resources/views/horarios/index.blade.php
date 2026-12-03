
<x-app-layout>

    <x-slot name="header"><div><p class="text-sm font-medium text-emerald-700">CitasMedicas / Administración</p><h2 class="text-2xl font-bold text-slate-900">Horarios médicos</h2><p class="mt-1 text-sm text-slate-500">Consulta y administra la disponibilidad semanal de cada profesional.</p></div></x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            @if (session('success'))
                <div class="cm-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())<div class="cm-alert-error">{{ $errors->first() }}</div>@endif

            <div class="mb-5 flex justify-end">
                <a href="{{ route('horarios.create') }}"
                   class="cm-btn-primary">
                    Registrar horario
                </a>
            </div>

            <div class="cm-card overflow-x-auto">

                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Médico</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Día</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Hora inicio</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Hora fin</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Disponibilidad</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($horarios as $horario)
                            <tr class="transition hover:bg-slate-50">
                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $horario->medico->user->name }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    @php
                                        $dias = [
                                            1 => 'Lunes',
                                            2 => 'Martes',
                                            3 => 'Miércoles',
                                            4 => 'Jueves',
                                            5 => 'Viernes',
                                            6 => 'Sábado',
                                            7 => 'Domingo'
                                        ];
                                    @endphp

                                    {{ $dias[$horario->dia_semana] ?? 'No definido' }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ \Carbon\Carbon::parse($horario->hora_inicio)->format('h:i A') }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ \Carbon\Carbon::parse($horario->hora_fin)->format('h:i A') }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    @if ($horario->disponible)
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded">
                                            Disponible
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded">
                                            No disponible
                                        </span>
                                    @endif
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    <div class="flex gap-3">

                                        <a href="{{ route('horarios.show', $horario) }}"
                                           class="font-medium text-sky-700 hover:text-sky-900">
                                            Ver
                                        </a>

                                        <a href="{{ route('horarios.edit', $horario) }}"
                                           class="font-medium text-amber-700 hover:text-amber-900">
                                            Editar
                                        </a>

                                        <form action="{{ route('horarios.destroy', $horario) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Deseas eliminar este horario?')">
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
                                <td colspan="6" class="p-4 text-center text-gray-500">
                                    No hay horarios registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
                <div class="border-t border-slate-100 p-4">{{ $horarios->links() }}</div>
        </div>
    </div>

</x-app-layout>
