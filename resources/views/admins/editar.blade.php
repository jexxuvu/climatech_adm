@extends('plantilla.base')

@section('titulo', 'Editar Administrador')

@section('contenido')
<section class="min-h-screen flex items-center justify-center py-10" style="background:#23272a;">
  <div class="w-full max-w-xl min-w-[320px] py-12 px-8" style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Editar Administrador</h2>
      <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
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
    
    <div class="mb-4 flex justify-end">
      <a href="{{ route('admin.listar') }}" class="px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Regresar</a>
    </div>
    <form action="{{ route('admin.actualizar', $admin->id) }}" method="POST" enctype="multipart/form-data" class="w-full">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6 w-full">
        <div>
          <label for="usuario" class="text-base font-medium mb-2 block" style="color:#fff;">Usuario</label>
          <input type="text" name="usuario" id="usuario" value="{{ old('usuario', $admin->usuario) }}" class="bg-white border text-sm w-full px-3 py-1 transition" style="border-color:#99aab5; color:#23272a;" readonly>
        </div>
        <div>
          <label for="contrasena" class="text-base font-medium mb-2 block" style="color:#fff;">Contraseña</label>
          <input type="password" name="contrasena" id="contrasena" class="bg-white border text-sm w-full px-3 py-1 transition @error('contrasena') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" placeholder="Dejar vacío para mantener la actual">
          @error('contrasena')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="nombres" class="text-base font-medium mb-2 block" style="color:#fff;">Nombres</label>
          <input type="text" name="nombres" id="nombres" value="{{ old('nombres', $admin->nombres) }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('nombres') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" placeholder="Nombres del empleado" required>
          @error('nombres')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="apellidos" class="text-base font-medium mb-2 block" style="color:#fff;">Apellidos</label>
          <input type="text" name="apellidos" id="apellidos" value="{{ old('apellidos', $admin->apellidos) }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('apellidos') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" placeholder="Apellidos del empleado" required>
          @error('apellidos')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="rol" class="text-base font-medium mb-2 block" style="color:#fff;">Rol</label>
          <select id="rol" name="rol" class="bg-white border text-sm w-full px-3 py-1 transition @error('rol') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="">Selecciona</option>
            <option value="maestro" {{ old('rol', $admin->rol) == 'maestro' ? 'selected' : '' }}>Maestro</option>
            <option value="supervisor" {{ old('rol', $admin->rol) == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
            <option value="operador" {{ old('rol', $admin->rol) == 'operador' ? 'selected' : '' }}>Operador</option>
          </select>
          @error('rol')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="estado" class="text-base font-medium mb-2 block" style="color:#fff;">Estado</label>
          <select id="estado" name="estado" class="bg-white border text-sm w-full px-3 py-1 transition @error('estado') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="">Selecciona</option>
            <option value="activo" {{ old('estado', $admin->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="suspension" {{ old('estado', $admin->estado) == 'suspension' ? 'selected' : '' }}>Suspensión</option>
            <option value="baja" {{ old('estado', $admin->estado) == 'baja' ? 'selected' : '' }}>Baja</option>
          </select>
          @error('estado')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div class="lg:col-span-2">
          <img src="{{ $admin->imagen }}" alt="{{ $admin->nombres }}" class="w-60 h-40 rounded-full mb-2">
          <label for="imagen" class="text-base font-medium mb-2 block" style="color:#fff;">Imagen</label>
          <div class="flex gap-2 w-full">
            <input id="nombre_archivo" type="text" readonly value="{{ $admin->imagen ? $admin->imagen : 'Seleccionar archivo' }}" class="bg-white border text-sm flex-1 px-3 py-1 transition cursor-pointer" style="pointer-events: none; border-color:#99aab5; color:#23272a;">
            <button type="button" id="btn_subir" class="btn-sec px-2 py-1 rounded-xl font-semibold transition flex-shrink-0" style="background:#99aab5; color:#23272a;" onclick="document.getElementById('imagen').click()">
              <img src="/images/subir-flecha-arriba.png" alt="Subir" class="w-5 h-5 mx-auto" />
            </button>
          </div>
          <input type="file" name="imagen" id="imagen" class="hidden" accept="image/*" onchange="document.getElementById('nombre_archivo').value = this.files[0] ? this.files[0].name : '{{ $admin->imagen ? $admin->imagen : "Seleccionar archivo" }}'">
          @error('imagen')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
      </div>
      <div class="flex justify-center gap-4 mt-8 mb-10">
        <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Actualizar Administrador</button>
        <a href="{{ route('admin.listar') }}" class="px-2 py-2 rounded-xl font-medium text-sm transition flex items-center justify-center" style="background:#99aab5; color:#23272a;" title="Ver listado de administradores">
          <img src="/images/archivos.png" alt="Listado" class="w-5 h-5" />
        </a>
        <a href="{{ route('inicio') }}" class="px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#99aab5; color:#23272a;">Salir</a>
      </div>
    </form>
  </div>
</section>
@endsection 