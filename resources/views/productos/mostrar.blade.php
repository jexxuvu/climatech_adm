@extends('plantilla.base')

@section('titulo', 'Detalle Producto')

@section('contenido')
<section class="min-h-screen flex items-center justify-center py-10" style="background:#23272a;">
  <div class="w-full max-w-lg min-w-[320px] py-12 px-8" style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Detalle del Producto</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
    </div>
    <div class="flex flex-col items-center">
      <div class="w-32 h-32 rounded-full mb-4 overflow-hidden">
        <img src="{{ $producto->imagen_1 }}" alt="{{ $producto->nombre }}" class="w-full h-full object-cover">
      </div>
      <div class="bg-gray-800 rounded-lg p-4 w-full mb-4">
        <p class="text-lg text-white font-semibold mb-2">{{ $producto->nombre }}</p>
        <p class="text-gray-300 mb-1"><b>Descripción:</b> {{ $producto->descripcion }}</p>
        <p class="text-gray-300 mb-1"><b>Precio:</b> ${{ number_format($producto->precio, 2) }}</p>
        <p class="text-gray-300 mb-1"><b>Existencia:</b> {{ $producto->existencia }}</p>
        <p class="text-gray-300 mb-1"><b>Descuento:</b> {{ $producto->descuento }}%</p>
        <p class="text-gray-300 mb-1"><b>Estado:</b> 
          @if($producto->estado == 'activo')
            <span class="h-2.5 w-2.5 rounded-full bg-green-500 inline-block"></span> Activo
          @else
            <span class="h-2.5 w-2.5 rounded-full bg-red-500 inline-block"></span> Descontinuado
          @endif
        </p>
        @if($producto->modelo_3d)
          <p class="text-gray-300 mb-1"><b>Modelo 3D:</b> <a href="{{ $producto->modelo_3d }}" target="_blank" class="text-blue-400 hover:underline">Ver modelo</a></p>
        @endif
      </div>
      
      <!-- Imágenes adicionales -->
      <div class="bg-gray-800 rounded-lg p-4 w-full mb-4">
        <p class="text-white font-semibold mb-2">Imágenes del Producto</p>
        <div class="grid grid-cols-3 gap-2">
          <img src="{{ $producto->imagen_1 }}" alt="Imagen 1" class="w-full h-20 object-cover rounded">
          <img src="{{ $producto->imagen_2 }}" alt="Imagen 2" class="w-full h-20 object-cover rounded">
          <img src="{{ $producto->imagen_3 }}" alt="Imagen 3" class="w-full h-20 object-cover rounded">
        </div>
      </div>
      
      <a href="{{ route('producto.listar') }}" class="mt-6 px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#99aab5; color:#23272a;">Volver al listado</a>
    </div>
  </div>
</section>
@endsection 