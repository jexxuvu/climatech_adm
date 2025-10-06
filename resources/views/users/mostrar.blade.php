@extends('plantilla.base')

@section('titulo', 'Detalle Usuario')

@section('contenido')
<section class="min-h-screen flex items-center justify-center py-10" style="background:#23272a;">
  <div class="w-full max-w-md min-w-[320px] py-12 px-8" style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Detalle del Usuario</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
    </div>
    <div class="flex flex-col items-center">
      <div class="w-32 h-32 rounded-full mb-4 bg-gray-600 flex items-center justify-center overflow-hidden">
        <img src="{{ asset($user->imagen ?? 'storage/imagenes/users/user_default.png') }}" alt="Avatar" class="w-32 h-32 object-cover rounded-full">
      </div>
      <div class="bg-gray-800 rounded-lg p-4 w-full mb-4">
        <p class="text-lg text-white font-semibold mb-2">{{ $user->name }} {{ $user->apellido_paterno }} {{ $user->apellido_materno }}</p>
        <p class="text-gray-300 mb-1"><b>Email:</b> {{ $user->email }}</p>
        <p class="text-gray-300 mb-1"><b>Teléfono:</b> {{ $user->telefono }}</p>
        <p class="text-gray-300 mb-1"><b>Calle:</b> {{ $user->calle }}</p>
        <p class="text-gray-300 mb-1"><b>Número Exterior:</b> {{ $user->numero_exterior }}</p>
        <p class="text-gray-300 mb-1"><b>País:</b> {{ $user->pais }}</p>
        <p class="text-gray-300 mb-1"><b>Estado:</b> {{ $user->estado }}</p>
        <p class="text-gray-300 mb-1"><b>Ciudad:</b> {{ $user->ciudad }}</p>
        <p class="text-gray-300 mb-1"><b>Localidad:</b> {{ $user->localidad }}</p>
        <p class="text-gray-300 mb-1"><b>CCP:</b> {{ $user->ccp }}</p>
      </div>
      <a href="{{ route('user.listar') }}" class="mt-6 px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#99aab5; color:#23272a;">Volver al listado</a>
    </div>
  </div>
</section>
@endsection 