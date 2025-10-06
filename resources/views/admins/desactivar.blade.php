@extends('plantilla.base')

@section('titulo', 'Desactivar Administrador')

@section('contenido')
<section class="min-h-screen flex items-center justify-center py-10" style="background:#23272a;">
  <div class="w-full max-w-md min-w-[320px] py-12 px-8" style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Confirmar desactivación</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
    </div>
    <div class="flex flex-col items-center">
      <img src="{{ $admin->imagen }}" alt="{{ $admin->nombres }}" class="w-32 h-32 rounded-full mb-4">
      <div class="bg-gray-800 rounded-lg p-4 w-full mb-4">
        <p class="text-lg text-white font-semibold mb-2">{{ $admin->nombres }} {{ $admin->apellidos }}</p>
        <p class="text-gray-300 mb-1"><b>Usuario:</b> {{ $admin->usuario }}</p>
        <p class="text-gray-300 mb-1"><b>Rol:</b> {{ ucfirst($admin->rol) }}</p>
        <p class="text-gray-300 mb-1"><b>Estado actual:</b> {{ $admin->estado }}</p>
      </div>
      @if($admin->estado != 'baja')
      <form action="{{ route('admin.desactivar', $admin->id) }}" method="POST" class="w-full flex flex-col items-center">
        @csrf
        @method('PUT')
        <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition mb-2" style="background:#e53e3e; color:#fff;">Desactivar administrador</button>
      </form>
      @else
      <div class="text-red-400 font-bold mb-2">Este administrador ya está dado de baja.</div>
      @endif
      <a href="{{ route('admin.listar') }}" class="mt-2 px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#99aab5; color:#23272a;">Cancelar y volver</a>
    </div>
  </div>
</section>
@endsection 