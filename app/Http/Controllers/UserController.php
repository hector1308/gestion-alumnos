<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar listado de todos los usuarios (solo admins)
     */
    public function index()
    {
        $this->authorize('viewAny', User::class);

        $users = User::orderBy('name')->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * Mostrar detalle de un usuario (solo admins)
     */
    public function show(User $user)
    {
        $this->authorize('view', $user);

        return view('users.show', compact('user'));
    }

    /**
     * Mostrar formulario de edición de usuario (admins o dueño del perfil)
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    /**
     * Actualizar usuario
     */
    public function update(UpdateProfileRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        // Subir foto si se envió
        if ($request->hasFile('photo')) {
            if ($user->photo_path && Storage::disk('public')->exists($user->photo_path)) {
                Storage::disk('public')->delete($user->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('profiles', 'public');
        }

        // Actualizar campos
        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? null;
        $user->professional_url = $data['professional_url'] ?? null;
        if (isset($data['photo_path'])) {
            $user->photo_path = $data['photo_path'];
        }

        $user->save();

        // Redirigir al detalle del usuario usando rutas admin
        return redirect()->route('admin.users.show', $user)
                         ->with('success', 'Usuario actualizado correctamente.');
    }
}


