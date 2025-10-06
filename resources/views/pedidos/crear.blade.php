@extends('plantilla.base')

@section('titulo', 'Crear Pedido')

@section('contenido')
<section style="background:#23272a; min-height:100vh;" class="flex items-center justify-center py-10">
  <div style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;" class="w-full max-w-xl min-w-[320px] py-12 px-8">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Agregar Pedido</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
    </div>
    <form action="#" method="POST">
      @csrf
      <div class="grid grid-cols-1 gap-y-6 w-full">
        <div>
          <label for="pedido_cliente_id" class="text-base font-medium mb-2 block" style="color:#fff;">ID de Cliente</label>
          <input type="number" name="cliente_id" id="pedido_cliente_id" class="bg-white border text-sm w-full px-3 py-1 transition" style="border-color:#99aab5; color:#23272a;" placeholder="Escribe el ID del cliente" required>
        </div>
        <div>
          <label for="pedido_fecha" class="text-base font-medium mb-2 block" style="color:#fff;">Fecha</label>
          <input type="datetime-local" name="fecha" id="pedido_fecha" class="bg-white border text-sm w-full px-3 py-1 transition" style="border-color:#99aab5; color:#23272a;" required>
        </div>
        <div>
          <label for="pedido_total" class="text-base font-medium mb-2 block" style="color:#fff;">Total ($)</label>
          <input type="number" name="total" id="pedido_total" step="0.01" class="bg-white border text-sm w-full px-3 py-1 transition" style="border-color:#99aab5; color:#23272a;" placeholder="Ej. 250.50" required>
        </div>
        <div>
          <label for="pedido_estado" class="text-base font-medium mb-2 block" style="color:#fff;">Estado</label>
          <select id="pedido_estado" name="estado" class="bg-white border text-sm w-full px-3 py-1 transition" style="border-color:#99aab5; color:#23272a;" required>
            <option value="">Selecciona</option>
            <option value="pendiente">Pendiente</option>
            <option value="pagado">Pagado</option>
            <option value="enviado">Enviado</option>
            <option value="entregado">Entregado</option>
            <option value="cancelado">Cancelado</option>
          </select>
        </div>
      </div>
      <div class="flex justify-center gap-4 mt-8 mb-4">
        <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Agregar Pedido</button>
        <a href="{{ route('pedido.listar') }}" class="px-2 py-2 rounded-xl font-medium text-sm transition flex items-center justify-center" style="background:#99aab5; color:#23272a;" title="Ver listado de pedidos">
          <img src="/images/archivos.png" alt="Listado" class="w-5 h-5" />
        </a>
      </div>
    </form>
  </div>
</section>
@endsection
