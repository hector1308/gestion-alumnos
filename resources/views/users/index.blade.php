<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Usuarios</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium">Nombre</th>
                                <th class="px-3 py-2 text-left text-xs font-medium">Email</th>
                                <th class="px-3 py-2 text-left text-xs font-medium">Teléfono</th>
                                <th class="px-3 py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach($users as $user)
                            <tr>
                                <td class="px-3 py-2">{{ $user->name }}</td>
                                <td class="px-3 py-2">{{ $user->email }}</td>
                                <td class="px-3 py-2">{{ $user->phone }}</td>
                                <td class="px-3 py-2 text-right">
                                    <a class="text-blue-600 hover:underline" href="{{ route('admin.users.show', $user) }}">Ver</a>
                                    <a class="text-green-600 hover:underline ml-2" href="{{ route('admin.users.edit', $user) }}">Editar</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

