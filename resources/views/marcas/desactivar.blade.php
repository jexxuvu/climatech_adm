@extends('plantilla.base')

@section('titulo', 'Desactivar Marca')

@section('contenido')
<section class="min-h-screen flex items-center justify-center py-10" style="background:#23272a;">
  <div class="w-full max-w-md min-w-[320px] py-12 px-8" style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Confirmar desactivación</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
    </div>
    <div class="flex flex-col items-center">
      <img src="{{ $marca->imagen }}" alt="{{ $marca->nombre }}" class="w-32 h-32 rounded-full mb-4 object-cover">
      <div class="bg-gray-800 rounded-lg p-4 w-full mb-4">
        <p class="text-lg text-white font-semibold mb-2">{{ $marca->nombre }}</p>
        <p class="text-gray-300 mb-1"><b>Estado actual:</b> {{ $marca->estado }}</p>
      </div>
      @if($marca->estado != 'inactiva')
      <form action="{{ route('marcas.desactivar', $marca->id) }}" method="POST" class="w-full flex flex-col items-center">
        @csrf
        @method('PUT')
        <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition mb-2" style="background:#e53e3e; color:#fff;">Desactivar marca</button>
      </form>
      @else
      <div class="text-red-400 font-bold mb-2">Esta marca ya está inactiva.</div>
      @endif
      <a href="{{ route('marca.listar') }}" class="mt-2 px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#99aab5; color:#23272a;">Cancelar y volver</a>
    </div>
  </div>
</section>
@endsection 