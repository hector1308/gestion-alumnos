<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Principal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Mensaje general -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("¡Has iniciado sesión!") }}
                </div>
            </div>

            <!-- Botón visible solo para administradores -->
            @if(auth()->user()->is_admin)
                <div class="mt-4">
                    <a href="{{ route('admin.users.index') }}" 
                       class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                       Ver Usuarios
                    </a>
                </div>
            @endif

            <!-- Tarjeta de perfil para alumnos -->
            @if(!auth()->user()->is_admin)
                <div class="mt-10">
                    <div class="max-w-md mx-auto bg-gradient-to-r from-indigo-500 to-purple-500 shadow-xl rounded-2xl overflow-hidden text-black">
                        <div class="flex flex-col sm:flex-row items-center p-6">

                            <!-- Foto de perfil -->
                            <img class="w-24 h-24 rounded-full object-cover border-4 border-white"
                                 src="{{ Auth::user()->photo_url }}"
                                 alt="Foto de perfil">

                            <!-- Información del usuario -->
                            <div class="mt-4 sm:mt-0 sm:ml-6 flex-1 text-center sm:text-left">
                                <h2 class="text-2xl font-bold text-black">{{ Auth::user()->name }}</h2>
                                <p class="mt-1 text-black">Email: {{ Auth::user()->email }}</p>
                                <p class="mt-1 text-black">Teléfono: {{ Auth::user()->phone ?? 'No registrado' }}</p>
                                <p class="mt-1 text-black">Rol: {{ auth()->user()->is_admin ? 'Administrador' : 'Alumno' }}</p>

                                <a href="{{ route('profile.edit') }}"
                                   class="inline-block mt-4 px-4 py-2 bg-white text-indigo-600 font-semibold rounded-lg shadow hover:bg-gray-100 transition">
                                   Editar perfil
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>




