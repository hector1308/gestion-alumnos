# Registro: foto de perfil obligatoria

Breeze genera un `RegisteredUserController` y la vista `register.blade.php`.
Este overlay NO sobrescribe esos archivos. Para hacer la foto obligatoria:

1) Edita `app/Http/Controllers/Auth/RegisteredUserController.php`:
   - Valida y guarda la foto en `public/profiles` y setea `photo_path`.
2) Edita `resources/views/auth/register.blade.php` para agregar `<input type="file" name="photo" required>`.

Ejemplo rápido de cambios:

**Controller (store):**
```php
// ... dentro de store(Request $request)
$request->validate([
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
    'phone' => ['required', 'string', 'max:20'],
    'professional_url' => ['nullable', 'url'],
    'photo' => ['required', 'image', 'max:2048'],
]);

$photoPath = $request->file('photo')->store('profiles', 'public');

$user = User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => Hash::make($request->password),
    'phone' => $request->phone,
    'professional_url' => $request->professional_url,
    'photo_path' => $photoPath,
]);
```

**Vista register.blade.php (agrega campos):**
```blade
<div class="mt-4">
    <x-input-label for="phone" value="Teléfono" />
    <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" required />
    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="professional_url" value="URL Profesional" />
    <x-text-input id="professional_url" class="block mt-1 w-full" type="url" name="professional_url" />
    <x-input-error :messages="$errors->get('professional_url')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="photo" value="Foto de perfil" />
    <input id="photo" class="block mt-1 w-full" type="file" name="photo" required />
    <x-input-error :messages="$errors->get('photo')" class="mt-2" />
</div>
```
