<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl w-full flex flex-col md:flex-row items-center md:items-start bg-white p-8 rounded-xl shadow-md">
            
            <!-- Texto -->
            <div class="md:w-1/2 text-center md:text-left mb-8 md:mb-0 md:pr-8">
                <h1 class="text-4xl font-extrabold text-gray-900 mb-4">
                    Sistema de Gestión de Alumnos
                </h1>
                <p class="text-lg text-gray-600 mb-6">
                    Administra, organiza y consulta toda la información de tus alumnos de manera rápida y segura.
                </p>
                <div class="flex justify-center md:justify-start gap-4">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" 
                           class="inline-block px-6 py-3 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700">
                           Iniciar Sesión
                        </a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" 
                           class="inline-block px-6 py-3 bg-gray-200 text-gray-900 font-medium rounded-md hover:bg-gray-300">
                           Registrarse
                        </a>
                    @endif
                </div>
            </div>

            <!-- Imagen -->
            <div class="md:w-1/2 flex justify-center">
                <img src="{{ asset('images/estudiantes-flat.png') }}" 
                     alt="Estudiantes" class="w-64">
            </div>

        </div>
    </div>
</x-guest-layout>


