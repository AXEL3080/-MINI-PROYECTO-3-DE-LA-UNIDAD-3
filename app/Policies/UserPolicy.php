<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function viewDashboard(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    // Regla compleja: el administrador edita a cualquiera;
    // el gerente solo edita a clientes (nunca a gerentes ni administradores)
    public function update(User $user, User $target): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $target->isCustomer();
        }

        return false;
    }

    // Solo el administrador puede cambiar el rol de alguien
    public function changeRole(User $user, User $target): bool
    {
        return $user->isAdmin();
    }

    // El administrador puede eliminar a otros, nunca a sí mismo
    public function delete(User $user, User $target): bool
    {
        return $user->isAdmin() && $user->id !== $target->id;
    }
}