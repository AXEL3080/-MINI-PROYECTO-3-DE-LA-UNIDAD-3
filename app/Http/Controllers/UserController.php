<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        return view('users.index', [
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('users.form', ['user' => new User()]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $datos = $request->validated();

        User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => $datos['password'],
            'role' => $datos['role'],
        ]);

        return redirect()->route('users.index')->with('status', 'Usuario creado correctamente.');
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('users.form', ['user' => $user]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $datos = $request->validated();

        $user->name = $datos['name'];
        $user->email = $datos['email'];

        // La contraseña solo cambia si se escribió una nueva
        if (! empty($datos['password'])) {
            $user->password = $datos['password'];
        }

        // Solo quien tiene permiso puede cambiar el rol
        if (isset($datos['role']) && $request->user()->can('changeRole', $user)) {
            $user->role = $datos['role'];
        }

        $user->save();

        return redirect()->route('users.index')->with('status', 'Usuario actualizado.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        // Un usuario con compras o ventas no se borra (protege el historial)
        if ($user->purchases()->exists() || $user->products()->whereHas('sales')->exists()) {
            return redirect()->route('users.index')
                ->with('status', 'No puedes eliminar un usuario con compras o ventas registradas.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'Usuario eliminado.');
    }
}