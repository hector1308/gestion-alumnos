<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Perfil de {{ $user->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($user->photo_path)
                        <img src="{{ asset('storage/'.$user->photo_path) }}" class="w-24 h-24 rounded-full mb-4" alt="Foto de perfil">
                    @endif
                    <p><strong>Nombre:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Teléfono:</strong> {{ $user->phone }}</p>
                    <p><strong>URL Profesional:</strong>
                        @if($user->professional_url)
                            <a class="text-blue-600 hover:underline" href="{{ $user->professional_url }}" target="_blank">{{ $user->professional_url }}</a>
                        @else
                            —
                        @endif
                    </p>

                    @can('update', $user)
                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-md">Editar</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

