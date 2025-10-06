@extends('plantilla.base')

@section('titulo', 'Desactivar Producto')

@section('contenido')
<section class="min-h-screen flex items-center justify-center py-10" style="background:#23272a;">
  <div class="w-full max-w-3xl min-w-[320px] py-12 px-8" style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Desactivar Producto</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
      <div class="bg-gray-800 rounded-lg p-4 w-full mb-4 md:mb-0">
        <p class="text-lg text-white font-semibold mb-2">Producto #{{ $producto->id }}</p>
        <p class="text-gray-300 mb-1"><b>Nombre:</b> {{ $producto->nombre }}</p>
        <p class="text-gray-300 mb-1"><b>Marca:</b> {{ $producto->marca->nombre ?? '-' }}</p>
        <p class="text-gray-300 mb-1"><b>Tipo:</b> {{ $producto->tipo->nombre ?? '-' }}</p>
        <p class="text-gray-300 mb-1"><b>Subtipo:</b> {{ $producto->subtipo->nombre ?? '-' }}</p>
        <p class="text-gray-300 mb-1"><b>Presentación:</b> {{ $producto->presentacion->nombre ?? '-' }}</p>
        <p class="text-gray-300 mb-1"><b>Precio:</b> ${{ number_format($producto->precio, 2) }}</p>
        <p class="text-gray-300 mb-1"><b>Existencia:</b> {{ $producto->existencia }}</p>
        <p class="text-gray-300 mb-1"><b>Estado:</b> {{ ucfirst($producto->estado) }}</p>
      </div>
      <div class="bg-gray-800 rounded-lg p-4 w-full flex flex-col items-center">
        @if($producto->imagen_1)
          <img src="{{ $producto->imagen_1 }}" alt="{{ $producto->nombre }}" class="w-32 h-32 rounded object-cover mb-2">
        @else
          <span class="text-gray-500">Sin imagen</span>
        @endif
        <p class="text-gray-300 mt-2"><b>Modelo 3D:</b> {{ $producto->modelo_3d ? 'Disponible' : 'Sin modelo' }}</p>
      </div>
    </div>
    @if($producto->estado != 'descontinuado')
    <form action="{{ route('productos.desactivar', $producto->id) }}" method="POST" class="w-full flex justify-center mt-4">
      @csrf
      @method('PUT')
      <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition" style="background:#e53e3e; color:#fff;">Desactivar Producto</button>
    </form>
    @else
    <div class="text-red-400 font-bold text-center mt-4">Este producto ya está descontinuado.</div>
    @endif
    <div class="flex justify-center mt-6">
      <a href="{{ url('/productos/listar') }}" class="px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#99aab5; color:#23272a;">Volver al listado</a>
    </div>
  </div>
</section>
@endsection 