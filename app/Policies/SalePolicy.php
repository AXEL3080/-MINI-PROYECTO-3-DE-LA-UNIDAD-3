<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isManager() || $user->isCustomer();
    }

    // Gerente ve todas; el cliente solo las que compró o vendió
    public function view(User $user, Sale $sale): bool
    {
        return $user->isManager()
            || $sale->buyer_id === $user->id
            || $sale->product->user_id === $user->id;
    }

    // Tickets: gerente ve todos; cliente solo los suyos (como comprador)
    public function viewTicket(User $user, Sale $sale): bool
    {
        return $user->isManager() || $sale->buyer_id === $user->id;
    }

    // Validar: solo gerente, y solo ventas pendientes
    public function validateSale(User $user, Sale $sale): bool
    {
        return $user->isManager() && $sale->status === Sale::STATUS_PENDING;
    }

    // Ver todas las ventas: solo el gerente
    public function viewAll(User $user): bool
    {
        return $user->isManager();
    }

    // Subir comprobantes: misma regla que ver la venta, con permiso propio
    public function uploadReceipt(User $user, Sale $sale): bool
    {
        return $this->view($user, $sale);
    }
}
