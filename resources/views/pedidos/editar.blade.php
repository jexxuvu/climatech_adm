@extends('plantilla.base')

@section('titulo', 'Editar Pedido')

@section('contenido')
<section style="background:#23272a; min-height:100vh;" class="flex items-center justify-center py-10">
  <div style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;" class="w-full max-w-xl min-w-[320px] py-12 px-8">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Editar Pedido</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
    </div>
    @if ($errors->any())
      <div class="mb-4 p-4 rounded-lg" style="background:#f56565; color:#fff; border:1px solid #e53e3e;">
        <h4 class="font-bold mb-2">Por favor corrige los siguientes errores:</h4>
        <ul class="list-disc list-inside text-sm">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <div class="mb-4 flex justify-end">
      <a href="{{ url('/pedidos/listar') }}" class="px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Regresar</a>
    </div>
    <form action="{{ url('/pedidos/actualizar/' . $pedido->id) }}" method="POST">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 gap-y-6 w-full">
        <div>
          <label for="pedido_cliente_id" class="text-base font-medium mb-2 block" style="color:#fff;">Cliente</label>
          <input type="text" name="cliente" id="pedido_cliente_id" value="{{ $pedido->cliente->name }} {{ $pedido->cliente->apellido_paterno }} {{ $pedido->cliente->apellido_materno }}" class="bg-white border text-sm w-full px-3 py-1 transition" style="color:#23272a;" readonly>
        </div>
        <div>
          <label for="pedido_fecha" class="text-base font-medium mb-2 block" style="color:#fff;">Fecha</label>
          <input type="datetime-local" name="fecha" id="pedido_fecha" value="{{ $pedido->fecha }}" class="bg-white border text-sm w-full px-3 py-1 transition" style="color:#23272a;" required>
        </div>
        <div>
          <label for="pedido_total" class="text-base font-medium mb-2 block" style="color:#fff;">Total ($)</label>
          <input type="number" name="total" id="pedido_total" step="0.01" value="{{ $pedido->total }}" class="bg-white border text-sm w-full px-3 py-1 transition" style="color:#23272a;" required>
        </div>
        <div>
          <label for="pedido_estado" class="text-base font-medium mb-2 block" style="color:#fff;">Estado</label>
          <select id="pedido_estado" name="estado" class="bg-white border text-sm w-full px-3 py-1 transition" style="color:#23272a;" required>
            <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="pagado" {{ $pedido->estado == 'pagado' ? 'selected' : '' }}>Pagado</option>
            <option value="enviado" {{ $pedido->estado == 'enviado' ? 'selected' : '' }}>Enviado</option>
            <option value="entregado" {{ $pedido->estado == 'entregado' ? 'selected' : '' }}>Entregado</option>
            <option value="cancelado" {{ $pedido->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
          </select>
        </div>
      </div>
      <div class="flex justify-center gap-4 mt-8 mb-4">
        <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Actualizar Pedido</button>
        <a href="{{ url('/pedidos/listar') }}" class="px-2 py-2 rounded-xl font-medium text-sm transition flex items-center justify-center" style="background:#99aab5; color:#23272a;" title="Ver listado de pedidos">
          <img src="/images/archivos.png" alt="Listado" class="w-5 h-5" />
        </a>
      </div>
    </form>
  </div>
</section>
@endsection 