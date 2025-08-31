<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Editar Perfil</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-medium">Nombre</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full border rounded-md p-2">
                            @error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Teléfono</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full border rounded-md p-2">
                            @error('phone')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium">URL Profesional</label>
                            <input type="text" name="professional_url" value="{{ old('professional_url', $user->professional_url) }}" class="mt-1 w-full border rounded-md p-2">
                            @error('professional_url')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium">Foto de Perfil</label>
                            <input type="file" name="photo" class="mt-1 w-full border rounded-md p-2">
                            @error('photo')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                            @if($user->photo_path)
                                <p class="text-sm text-gray-600 mt-1">Actual: {{ $user->photo_path }}</p>
                            @endif
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
