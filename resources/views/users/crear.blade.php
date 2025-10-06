@extends('plantilla.base')

@section('titulo', 'Crear Usuario')

@section('contenido')
<section style="background:#23272a; min-height:100vh;" class="flex items-center justify-center py-10">
  <div style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;" class="w-full max-w-xl min-w-[320px] py-12 px-8">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Agregar Nuevo Cliente</h2>
      <div class="w-16 h-1 mx-auto mb-4" style="background:#7289da; border-radius: 4px;"></div>
      
      <!-- Conteo de clientes -->
      <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-green-600 text-white p-3 rounded-lg">
          <div class="text-2xl font-bold">{{ $clientesActivos ?? 0 }}</div>
          <div class="text-sm">Clientes Activos</div>
        </div>
        <div class="bg-red-600 text-white p-3 rounded-lg">
          <div class="text-2xl font-bold">{{ $clientesBaja ?? 0 }}</div>
          <div class="text-sm">Clientes Dados de Baja</div>
        </div>
      </div>
    </div>
    
    <!-- Mostrar errores generales -->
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
    
    <form action="{{ route('user.guardar') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-4 flex flex-col items-center">
        <label for="imagen" class="block text-base font-medium mb-2" style="color:#fff;">Foto de perfil</label>
        <input type="file" name="imagen" id="imagen" accept="image/*" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
        @error('imagen')
          <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
        @enderror
      </div>
      <div class="grid grid-cols-1 gap-y-6 w-full">
        <!-- Datos personales -->
        <div>
          <label for="user_name" class="text-base font-medium mb-2 block" style="color:#fff;">Nombre</label>
          <input type="text" name="name" id="user_name" value="{{ old('name') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('name') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('name')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_apellido_paterno" class="text-base font-medium mb-2 block" style="color:#fff;">Apellido Paterno</label>
          <input type="text" name="apellido_paterno" id="user_apellido_paterno" value="{{ old('apellido_paterno') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('apellido_paterno') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('apellido_paterno')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_apellido_materno" class="text-base font-medium mb-2 block" style="color:#fff;">Apellido Materno</label>
          <input type="text" name="apellido_materno" id="user_apellido_materno" value="{{ old('apellido_materno') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('apellido_materno') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('apellido_materno')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_telefono" class="text-base font-medium mb-2 block" style="color:#fff;">Teléfono</label>
          <input type="text" name="telefono" id="user_telefono" value="{{ old('telefono') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('telefono') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('telefono')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <hr class="my-6 border-blue-400">
        <h3 class="text-lg font-bold mb-2 mt-2" style="color:#7289da;">Dirección</h3>
        <div>
          <label for="user_pais" class="text-base font-medium mb-2 block" style="color:#fff;">País</label>
          <input type="text" name="pais" id="user_pais" value="{{ old('pais') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('pais') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('pais')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_estado_dir" class="text-base font-medium mb-2 block" style="color:#fff;">Estado/Provincia</label>
          <input type="text" name="estado_dir" id="user_estado_dir" value="{{ old('estado_dir') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('estado_dir') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('estado_dir')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_ciudad" class="text-base font-medium mb-2 block" style="color:#fff;">Ciudad</label>
          <input type="text" name="ciudad" id="user_ciudad" value="{{ old('ciudad') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('ciudad') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('ciudad')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_calle" class="text-base font-medium mb-2 block" style="color:#fff;">Calle</label>
          <input type="text" name="calle" id="user_calle" value="{{ old('calle') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('calle') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('calle')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_numero_exterior" class="text-base font-medium mb-2 block" style="color:#fff;">Número Exterior</label>
          <input type="text" name="numero_exterior" id="user_numero_exterior" value="{{ old('numero_exterior') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('numero_exterior') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('numero_exterior')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_localidad" class="text-base font-medium mb-2 block" style="color:#fff;">Localidad</label>
          <input type="text" name="localidad" id="user_localidad" value="{{ old('localidad') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('localidad') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('localidad')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_ccp" class="text-base font-medium mb-2 block" style="color:#fff;">Código Postal (CCP)</label>
          <input type="text" name="ccp" id="user_ccp" value="{{ old('ccp') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('ccp') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('ccp')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_email" class="text-base font-medium mb-2 block" style="color:#fff;">E-Mail</label>
          <input type="email" name="email" id="user_email" value="{{ old('email') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('email') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('email')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_password" class="text-base font-medium mb-2 block" style="color:#fff;">Contraseña</label>
          <input type="password" name="password" id="user_password" class="bg-white border text-sm w-full px-3 py-1 transition @error('password') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('password')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="user_estado" class="text-base font-medium mb-2 block" style="color:#fff;">Status</label>
          <select id="user_estado" name="estado" class="bg-white border text-sm w-full px-3 py-1 transition @error('estado') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="activo" {{ old('estado', 'activo') == 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="baja" {{ old('estado') == 'baja' ? 'selected' : '' }}>Baja</option>
          </select>
          @error('estado')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
      </div>
      <div class="flex justify-center gap-4 mt-8 mb-4">
        <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Agregar Cliente</button>
        <a href="{{ route('user.listar') }}" class="px-2 py-2 rounded-xl font-medium text-sm transition flex items-center justify-center" style="background:#99aab5; color:#23272a;" title="Ver listado de clientes">
          <img src="/images/archivos.png" alt="Listado" class="w-5 h-5" />
        </a>
      </div>
    </form>
  </div>
</section>
@endsection
