@extends('plantilla.base')

@section('titulo', 'Detalle Administrador')

@section('contenido')
<section class="min-h-screen flex items-center justify-center py-10" style="background:#23272a;">
  <div class="w-full max-w-md min-w-[320px] py-12 px-8" style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Detalle del Administrador</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
    </div>
    <div class="flex flex-col items-center">
      <img src="{{ $admin->imagen }}" alt="{{ $admin->nombres }}" class="w-32 h-32 rounded-full mb-4">
      <div class="bg-gray-800 rounded-lg p-4 w-full mb-4">
        <p class="text-lg text-white font-semibold mb-2">{{ $admin->nombres }} {{ $admin->apellidos }}</p>
        <p class="text-gray-300 mb-1"><b>Usuario:</b> {{ $admin->usuario }}</p>
        <p class="text-gray-300 mb-1"><b>Rol:</b> {{ ucfirst($admin->rol) }}</p>
        <p class="text-gray-300 mb-1"><b>Estado:</b> 
          @if($admin->estado == 'activo')
            <span class="h-2.5 w-2.5 rounded-full bg-green-500 inline-block"></span> Activo
          @else
            <span class="h-2.5 w-2.5 rounded-full bg-red-500 inline-block"></span> Baja
          @endif
        </p>
      </div>
      <a href="{{ route('admin.listar') }}" class="mt-6 px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#99aab5; color:#23272a;">Volver al listado</a>
    </div>
  </div>
</section>
@endsection 