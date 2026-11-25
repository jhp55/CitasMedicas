<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-2xl font-bold text-white">+</span>
                    <span><strong class="block text-lg text-gray-800 dark:text-white">CitasMedicas</strong><small class="block text-xs text-gray-500">Gestión médica</small></span>
                </a>
                <div class="hidden sm:flex sm:items-center sm:gap-5">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Inicio</x-nav-link>
                    <x-nav-link :href="route('citas.index')" :active="request()->routeIs('citas.*')"> {{ auth()->user()->role === 'paciente' ? 'Mis citas' : (auth()->user()->role === 'medico' ? 'Mi agenda' : 'Citas') }}</x-nav-link>
                    @if(auth()->user()->role === 'paciente')
                        <x-nav-link :href="route('citas.create')">Agendar</x-nav-link>
                        <x-nav-link :href="route('paciente.historial')">Mi historial</x-nav-link>
                        <x-nav-link :href="route('paciente.medicamentos')">Medicamentos</x-nav-link>
                    @elseif(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('pacientes.index')">Pacientes</x-nav-link>
                        <x-nav-link :href="route('medicos.index')">Médicos</x-nav-link>
                        <x-nav-link :href="route('especialidades.index')">Especialidades</x-nav-link>
                        <x-nav-link :href="route('horarios.index')">Horarios</x-nav-link>
                        <x-nav-link :href="route('medicamentos.index')">Catálogo</x-nav-link>
                    @endif
                </div>
            </div>
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger"><button class="inline-flex items-center px-3 py-2 text-sm text-gray-600 dark:text-gray-300">{{ Auth::user()->name }} <span class="ml-2 text-xs uppercase">{{ Auth::user()->role }}</span></button></x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Mi perfil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">@csrf<x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Cerrar sesión</x-dropdown-link></form>
                    </x-slot>
                </x-dropdown>
            </div>
            <button @click="open = !open" class="sm:hidden px-3 text-gray-600">Menú</button>
        </div>
    </div>
    <div x-show="open" class="sm:hidden px-4 pb-4 space-y-2">
        <a class="block py-2" href="{{ route('dashboard') }}">Inicio</a>
        <a class="block py-2" href="{{ route('citas.index') }}">Citas</a>
        @if(auth()->user()->role === 'paciente')
            <a class="block py-2" href="{{ route('citas.create') }}">Agendar cita</a>
            <a class="block py-2" href="{{ route('paciente.historial') }}">Mi historial</a>
            <a class="block py-2" href="{{ route('paciente.medicamentos') }}">Medicamentos</a>
        @elseif(auth()->user()->role === 'admin')
            <a class="block py-2" href="{{ route('pacientes.index') }}">Pacientes</a>
            <a class="block py-2" href="{{ route('medicos.index') }}">Médicos</a>
            <a class="block py-2" href="{{ route('especialidades.index') }}">Especialidades</a>
            <a class="block py-2" href="{{ route('horarios.index') }}">Horarios</a>
            <a class="block py-2" href="{{ route('medicamentos.index') }}">Catálogo de medicamentos</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="py-2 text-red-600">Cerrar sesión</button></form>
    </div>
</nav>
