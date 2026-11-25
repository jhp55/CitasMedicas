<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="name" value="Nombre completo" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="tipo_documento" value="Tipo de documento" />
                <select id="tipo_documento" name="tipo_documento" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">Selecciona</option>
                    @foreach (['CC' => 'Cédula de ciudadanía', 'CE' => 'Cédula de extranjería', 'TI' => 'Tarjeta de identidad', 'Pasaporte' => 'Pasaporte'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('tipo_documento') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('tipo_documento')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="numero_documento" value="Número de documento" />
                <x-text-input id="numero_documento" class="block mt-1 w-full" name="numero_documento" :value="old('numero_documento')" required />
                <x-input-error :messages="$errors->get('numero_documento')" class="mt-2" />
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input-label for="telefono" value="Teléfono" />
                <x-text-input id="telefono" class="block mt-1 w-full" name="telefono" :value="old('telefono')" />
            </div>
            <div>
                <x-input-label for="fecha_nacimiento" value="Fecha de nacimiento" />
                <x-text-input id="fecha_nacimiento" class="block mt-1 w-full" type="date" name="fecha_nacimiento" :value="old('fecha_nacimiento')" />
            </div>
        </div>
        <div>
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="password_confirmation" value="Confirmar contraseña" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
        </div>
        <div class="flex items-center justify-between">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">¿Ya tienes cuenta?</a>
            <x-primary-button>Crear cuenta de paciente</x-primary-button>
        </div>
    </form>
</x-guest-layout>
