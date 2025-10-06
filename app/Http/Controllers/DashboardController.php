<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Pedido;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $ventasPorMes = Pedido::selectRaw('MONTH(fecha) as mes, YEAR(fecha) as año, SUM(total) as total_ventas')
            ->where('estado', '!=', 'cancelado')
            ->where('fecha', '>=', Carbon::now()->subMonths(11))
            ->groupBy('mes', 'año')
            ->orderBy('año')
            ->orderBy('mes')
            ->get();

        $meses = [];
        $ventas = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $fecha = Carbon::now()->subMonths($i);
            $mes = $fecha->format('M Y');
            $meses[] = $mes;
            
            $venta = $ventasPorMes->where('mes', $fecha->month)
                                  ->where('año', $fecha->year)
                                  ->first();
            
            $ventas[] = $venta ? $venta->total_ventas : 0;
        }

        $admins = Admin::where('estado', 'activo')
                      ->where('rol', 'supervisor')
                      ->select('usuario', 'nombres', 'apellidos', 'rol', 'estado')
                      ->limit(5)
                      ->get();

        return view('inicio_autenticado', compact('meses', 'ventas', 'admins'));
    }
} 