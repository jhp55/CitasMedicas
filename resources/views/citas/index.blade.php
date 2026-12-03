
<x-app-layout>

    <x-slot name="header"><div><p class="text-sm font-medium text-emerald-700">CitasMedicas / Administración</p><h2 class="text-2xl font-bold text-slate-900">Gestión de citas médicas</h2><p class="mt-1 text-sm text-slate-500">Consulta las citas registradas y su estado de atención.</p></div></x-slot>

    <div class="px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            @if (session('success'))
                <div class="cm-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())<div class="cm-alert-error">{{ $errors->first() }}</div>@endif



            <div class="cm-card overflow-x-auto">

                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Paciente</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Médico</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Fecha</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Hora</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Estado</th>
                            <th class="border-b border-slate-100 px-4 py-3 align-middle">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($citas as $cita)
                            <tr class="transition hover:bg-slate-50">
                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $cita->paciente->user->name }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ $cita->medico->user->name }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('h:i A') }}
                                    -
                                    {{ \Carbon\Carbon::parse($cita->hora_fin)->format('h:i A') }}
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    @if ($cita->estado == 'pendiente')
                                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded">
                                            Pendiente
                                        </span>
                                    @elseif ($cita->estado == 'confirmada')
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded">
                                            Confirmada
                                        </span>
                                    @elseif ($cita->estado == 'cancelada')
                                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded">
                                            Cancelada
                                        </span>
                                    @else
                                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded">
                                            Completada
                                        </span>
                                    @endif
                                </td>

                                <td class="border-b border-slate-100 px-4 py-3 align-middle">
                                    <div class="flex gap-3">

                                        <a href="{{ route('citas.show', $cita) }}"
                                           class="font-medium text-sky-700 hover:text-sky-900">
                                            Ver
                                        </a>

                                        @if(in_array($cita->estado, ['pendiente', 'confirmada']))
                                            <form action="{{ route('citas.cancelar', $cita) }}" method="POST" onsubmit="return confirm('¿Deseas cancelar esta cita?')">
                                                @csrf
                                                <button type="submit" class="font-medium text-rose-700 hover:text-rose-900">Cancelar</button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="transition hover:bg-slate-50">
                                <td colspan="6" class="p-4 text-center text-gray-500">
                                    No hay citas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</x-app-layout>
