@extends('plantilla.base')

@section('titulo', 'Editar Subtipo')

@section('contenido')
<section style="background:#23272a; min-height:100vh;" class="flex items-center justify-center py-10">
  <div style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;" class="w-full max-w-xl min-w-[320px] py-12 px-8">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Editar Subtipo</h2>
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
      <a href="{{ route('subtipo.listar') }}" class="px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Regresar</a>
    </div>
    <form action="{{ route('subtipo.actualizar', $subtipo->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 gap-y-6 w-full">
        <div>
          <label for="subtipo_nombre" class="text-base font-medium mb-2 block" style="color:#fff;">Nombre</label>
          <input type="text" name="nombre" id="subtipo_nombre" value="{{ old('nombre', $subtipo->nombre) }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('nombre') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('nombre')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <img src="{{ $subtipo->imagen }}" alt="{{ $subtipo->nombre }}" class="w-60 h-40 rounded-full mb-2">
          <label for="subtipo_imagen" class="text-base font-medium mb-2 block" style="color:#fff;">Imagen</label>
          <div class="flex gap-2 w-full">
            <input id="nombre_archivo_subtipo" type="text" readonly value="{{ $subtipo->imagen ? $subtipo->imagen : 'Seleccionar archivo' }}" class="bg-white border text-sm flex-1 px-3 py-1 transition cursor-pointer" style="pointer-events: none; border-color:#99aab5; color:#23272a;">
            <button type="button" id="btn_subir_subtipo" class="btn-sec px-2 py-1 rounded-xl font-semibold transition flex-shrink-0" style="background:#99aab5; color:#23272a;" onclick="document.getElementById('subtipo_imagen').click()">
              <img src="/images/subir-flecha-arriba.png" alt="Subir" class="w-5 h-5 mx-auto" />
            </button>
          </div>
          <input type="file" name="imagen" id="subtipo_imagen" class="hidden" accept="image/*" onchange="document.getElementById('nombre_archivo_subtipo').value = this.files[0] ? this.files[0].name : '{{ $subtipo->imagen ? $subtipo->imagen : "Seleccionar archivo" }}'">
          @error('imagen')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="subtipo_estado" class="text-base font-medium mb-2 block" style="color:#fff;">Estado</label>
          <select name="estado" id="subtipo_estado" class="bg-white border text-sm w-full px-3 py-1 transition @error('estado') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="activo" {{ old('estado', $subtipo->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="inactivo" {{ old('estado', $subtipo->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
          </select>
          @error('estado')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
      </div>
      <div class="flex justify-center gap-4 mt-8 mb-4">
        <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Actualizar Subtipo</button>
        <a href="{{ route('subtipo.listar') }}" class="px-2 py-2 rounded-xl font-medium text-sm transition flex items-center justify-center" style="background:#99aab5; color:#23272a;" title="Ver listado de subtipos">
          <img src="/images/archivos.png" alt="Listado" class="w-5 h-5" />
        </a>
      </div>
    </form>
  </div>
</section>
@endsection 