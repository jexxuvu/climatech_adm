@extends('plantilla.base')

@section('titulo', 'Rembolsar Pedido')

@section('contenido')
<section class="min-h-screen flex items-center justify-center py-10" style="background:#23272a;">
  <div class="w-full max-w-3xl min-w-[320px] py-12 px-8" style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Rembolsar Pedido</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#f97316; border-radius: 4px;"></div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
      <div class="bg-gray-800 rounded-lg p-4 w-full mb-4 md:mb-0">
        <p class="text-lg text-white font-semibold mb-2">Pedido #{{ $pedido->id }}</p>
        <p class="text-gray-300 mb-1"><b>Estado:</b> 
          @if($pedido->estado == 'pendiente')
            <span class="h-2.5 w-2.5 rounded-full bg-yellow-500 inline-block"></span> Pendiente
          @elseif($pedido->estado == 'pagado')
            <span class="h-2.5 w-2.5 rounded-full bg-green-500 inline-block"></span> Pagado
          @elseif($pedido->estado == 'enviado')
            <span class="h-2.5 w-2.5 rounded-full bg-blue-500 inline-block"></span> Enviado
          @elseif($pedido->estado == 'entregado')
            <span class="h-2.5 w-2.5 rounded-full bg-purple-500 inline-block"></span> Entregado
          @elseif($pedido->estado == 'cancelado')
            <span class="h-2.5 w-2.5 rounded-full bg-red-500 inline-block"></span> Cancelado
          @elseif($pedido->estado == 'rembolso')
            <span class="h-2.5 w-2.5 rounded-full bg-orange-500 inline-block"></span> Rembolso
          @endif
        </p>
        <p class="text-gray-300 mb-1"><b>Fecha:</b> {{ $pedido->fecha }}</p>
        <p class="text-gray-300 mb-1"><b>Total:</b> ${{ number_format($pedido->total, 2) }}</p>
      </div>
      <div class="bg-gray-800 rounded-lg p-4 w-full">
        <p class="text-lg text-white font-semibold mb-2">Cliente</p>
        <p class="text-gray-300 mb-1"><b>Nombre:</b> {{ $pedido->cliente->name }} {{ $pedido->cliente->apellido_paterno }} {{ $pedido->cliente->apellido_materno }}</p>
        <p class="text-gray-300 mb-1"><b>Email:</b> {{ $pedido->cliente->email }}</p>
        <p class="text-gray-300 mb-1"><b>Teléfono:</b> {{ $pedido->cliente->telefono }}</p>
        <p class="text-gray-300 mb-1"><b>Estado usuario:</b> {{ $pedido->cliente->estado }}</p>
      </div>
    </div>
    <div class="bg-gray-800 rounded-lg p-4 w-full mb-4">
      <p class="text-lg text-white font-semibold mb-2">Productos del Pedido</p>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-300 mb-4">
          <thead class="text-xs text-gray-400 uppercase bg-gray-700">
            <tr>
              <th class="px-2 py-2">Imagen</th>
              <th class="px-2 py-2">Producto</th>
              <th class="px-2 py-2">Cantidad</th>
              <th class="px-2 py-2">Precio unitario</th>
              <th class="px-2 py-2">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pedido->productosPedidos as $pp)
            <tr>
              <td class="px-2 py-2">
                @if($pp->producto && $pp->producto->imagen_1)
                  <img src="{{ $pp->producto->imagen_1 }}" alt="{{ $pp->producto->nombre }}" class="w-16 h-16 rounded object-cover">
                @else
                  <span class="text-gray-500">Sin imagen</span>
                @endif
              </td>
              <td class="px-2 py-2">{{ $pp->producto->nombre ?? '-' }}</td>
              <td class="px-2 py-2">{{ $pp->cantidad }}</td>
              <td class="px-2 py-2">${{ number_format($pp->precio_unitario, 2) }}</td>
              <td class="px-2 py-2">${{ number_format($pp->cantidad * $pp->precio_unitario, 2) }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    @if($pedido->estado != 'rembolso')
    <form action="{{ url('/pedidos/rembolsar/' . $pedido->id) }}" method="POST" class="w-full flex justify-center mt-4">
      @csrf
      <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition" style="background:#f97316; color:#fff;">Rembolsar Pedido</button>
    </form>
    @else
    <div class="text-orange-400 font-bold text-center mt-4">Este pedido ya está marcado como rembolso.</div>
    @endif
    <div class="flex justify-center mt-6">
      <a href="{{ url('/pedidos/listar') }}" class="px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#99aab5; color:#23272a;">Volver al listado</a>
    </div>
  </div>
</section>
@endsection 