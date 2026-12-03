<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard)
    {
    }

    public function index(): View
    {
        // Si el usuario no es administrador, Laravel responde 403
        $this->authorize('viewDashboard', User::class);

        return view('dashboard', [
            'totalUsuarios' => $this->dashboard->totalUsuarios(),
            'totalVendedores' => $this->dashboard->totalVendedores(),
            'totalCompradores' => $this->dashboard->totalCompradores(),
            'productosPorCategoria' => $this->dashboard->productosPorCategoria(),
            'productoMasVendido' => $this->dashboard->productoMasVendido(),
            'ventasPorVendedor' => $this->dashboard->ventasPorVendedor(),
            'compradorPorCategoria' => $this->dashboard->compradorMasFrecuentePorCategoria(),
        ]);
    }
}