<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\User;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PedidoController extends Controller
{
    public function registros()
    {
        $pedidos = Pedido::with('cliente')->orderBy('created_at', 'desc')->paginate(20);
        
        
        $pedidosPendientes = Pedido::where('estado', 'pendiente')->count();
        $pedidosPagados = Pedido::where('estado', 'pagado')->count();
        $pedidosEnviados = Pedido::where('estado', 'enviado')->count();
        $pedidosEntregados = Pedido::where('estado', 'entregado')->count();
        $pedidosCancelados = Pedido::where('estado', 'cancelado')->count();
        $pedidosRembolso = Pedido::where('estado', 'rembolso')->count();
        
        return view("/pedidos/listar")->with([
            "pedidos" => $pedidos,
            "pedidosPendientes" => $pedidosPendientes,
            "pedidosPagados" => $pedidosPagados,
            "pedidosEnviados" => $pedidosEnviados,
            "pedidosEntregados" => $pedidosEntregados,
            "pedidosCancelados" => $pedidosCancelados,
            "pedidosRembolso" => $pedidosRembolso
        ]);
    }



    public function mostrar($id)
    {
        $pedido = Pedido::with(['cliente', 'productosPedidos.producto'])->find($id);
        return view('/pedidos/mostrar')->with('pedido', $pedido);
    }



    public function rembolsarVista($id)
    {
        $pedido = Pedido::with(['cliente', 'productosPedidos.producto'])->find($id);
        return view('/pedidos/rembolsar')->with('pedido', $pedido);
    }

    public function rembolsarAccion($id)
    {
        try {
            \DB::beginTransaction();
            
            $pedido = Pedido::with('productosPedidos.producto')->find($id);
            
            if ($pedido && $pedido->estado !== 'rembolso') {
                // Restaurar existencias de los productos
                foreach ($pedido->productosPedidos as $productoPedido) {
                    $producto = $productoPedido->producto;
                    if ($producto) {
                        $producto->existencia += $productoPedido->cantidad;
                        $producto->save();
                    }
                }
                
                $pedido->estado = 'rembolso';
                $pedido->save();
            }
            
            \DB::commit();
            return redirect('/pedidos/listar')->with('success', 'Pedido marcado como rembolso exitosamente');
        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect('/pedidos/listar')->with('error', 'Error al procesar el rembolso: ' . $e->getMessage());
        }
    }


} 