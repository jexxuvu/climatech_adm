@extends('plantilla.base')

@section('titulo', 'Crear Producto')

@section('contenido')
<section style="background:#23272a; min-height:100vh;" class="flex items-center justify-center py-10">
  <div style="background:#2c2f33; border-radius:1rem; box-shadow:0 4px 24px #23272a22; border:1px solid #23272a; margin-top:2rem;" class="w-full max-w-xl min-w-[320px] py-12 px-8">
    <div class="mb-8 text-center">
      <h2 class="text-3xl font-bold mb-2" style="color:#fff;">Agregar Nuevo Producto</h2>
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
    
    <form action="{{ route('producto.guardar') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="grid grid-cols-1 gap-y-6 w-full">
        <div>
          <label for="producto_nombre" class="text-base font-medium mb-2 block" style="color:#fff;">Nombre</label>
          <input type="text" name="nombre" id="producto_nombre" value="{{ old('nombre') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('nombre') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('nombre')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_descripcion" class="text-base font-medium mb-2 block" style="color:#fff;">Descripción</label>
          <textarea id="producto_descripcion" name="descripcion" rows="4" value="{{ old('descripcion') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('descripcion') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;">{{ old('descripcion') }}</textarea>
          @error('descripcion')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_marca_id" class="text-base font-medium mb-2 block" style="color:#fff;">Marca</label>
          <select id="producto_marca_id" name="marca_id" class="bg-white border text-sm w-full px-3 py-1 transition @error('marca_id') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="">Selecciona una marca</option>
            @foreach($marcas as $marca)
              <option value="{{ $marca->id }}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>{{ $marca->nombre }}</option>
            @endforeach
          </select>
          @error('marca_id')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_tipo_id" class="text-base font-medium mb-2 block" style="color:#fff;">Tipo</label>
          <select id="producto_tipo_id" name="tipo_id" class="bg-white border text-sm w-full px-3 py-1 transition @error('tipo_id') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="">Selecciona un tipo</option>
            @foreach($tipos as $tipo)
              <option value="{{ $tipo->id }}" {{ old('tipo_id') == $tipo->id ? 'selected' : '' }}>{{ $tipo->nombre }}</option>
            @endforeach
          </select>
          @error('tipo_id')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_subtipo_id" class="text-base font-medium mb-2 block" style="color:#fff;">Subtipo</label>
          <select id="producto_subtipo_id" name="subtipo_id" class="bg-white border text-sm w-full px-3 py-1 transition @error('subtipo_id') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="">Selecciona un subtipo</option>
            @foreach($subtipos as $subtipo)
              <option value="{{ $subtipo->id }}" {{ old('subtipo_id') == $subtipo->id ? 'selected' : '' }}>{{ $subtipo->nombre }}</option>
            @endforeach
          </select>
          @error('subtipo_id')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_presentacion_id" class="text-base font-medium mb-2 block" style="color:#fff;">Presentación</label>
          <select id="producto_presentacion_id" name="presentacion_id" class="bg-white border text-sm w-full px-3 py-1 transition @error('presentacion_id') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="">Selecciona una presentación</option>
            @foreach($presentaciones as $presentacion)
              <option value="{{ $presentacion->id }}" data-subtipo="{{ $presentacion->subtipo_id }}">{{ $presentacion->nombre }}</option>
            @endforeach
          </select>
          @error('presentacion_id')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_precio" class="text-base font-medium mb-2 block" style="color:#fff;">Precio ($)</label>
          <input type="number" name="precio" id="producto_precio" step="0.01" value="{{ old('precio') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('precio') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('precio')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_existencia" class="text-base font-medium mb-2 block" style="color:#fff;">Existencia</label>
          <input type="number" name="existencia" id="producto_existencia" value="{{ old('existencia') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('existencia') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
          @error('existencia')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_descuento" class="text-base font-medium mb-2 block" style="color:#fff;">Descuento (%)</label>
          <input type="number" name="descuento" id="producto_descuento" step="0.01" value="{{ old('descuento') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('descuento') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;">
          @error('descuento')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_estado" class="text-base font-medium mb-2 block" style="color:#fff;">Estado</label>
          <select id="producto_estado" name="estado" class="bg-white border text-sm w-full px-3 py-1 transition @error('estado') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;" required>
            <option value="activo" {{ old('estado', 'activo') == 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="descontinuado" {{ old('estado') == 'descontinuado' ? 'selected' : '' }}>Descontinuado</option>
          </select>
          @error('estado')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_imagen_1" class="text-base font-medium mb-2 block" style="color:#fff;">Imagen 1</label>
          <div class="flex gap-2 w-full">
            <input id="nombre_archivo_img1" type="text" readonly value="Seleccionar archivo" class="bg-white border text-sm flex-1 px-3 py-1 transition cursor-pointer" style="pointer-events: none; border-color:#99aab5; color:#23272a;">
            <button type="button" id="btn_subir_img1" class="btn-sec px-2 py-1 rounded-xl font-semibold transition flex-shrink-0" style="background:#99aab5; color:#23272a;" onclick="document.getElementById('producto_imagen_1').click()">
              <img src="/images/subir-flecha-arriba.png" alt="Subir" class="w-5 h-5 mx-auto" />
            </button>
          </div>
          <input type="file" name="imagen_1" id="producto_imagen_1" class="hidden" accept="image/*" onchange="document.getElementById('nombre_archivo_img1').value = this.files[0] ? this.files[0].name : 'Seleccionar archivo'">
          @error('imagen_1')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_imagen_2" class="text-base font-medium mb-2 block" style="color:#fff;">Imagen 2</label>
          <div class="flex gap-2 w-full">
            <input id="nombre_archivo_img2" type="text" readonly value="Seleccionar archivo" class="bg-white border text-sm flex-1 px-3 py-1 transition cursor-pointer" style="pointer-events: none; border-color:#99aab5; color:#23272a;">
            <button type="button" id="btn_subir_img2" class="btn-sec px-2 py-1 rounded-xl font-semibold transition flex-shrink-0" style="background:#99aab5; color:#23272a;" onclick="document.getElementById('producto_imagen_2').click()">
              <img src="/images/subir-flecha-arriba.png" alt="Subir" class="w-5 h-5 mx-auto" />
            </button>
          </div>
          <input type="file" name="imagen_2" id="producto_imagen_2" class="hidden" accept="image/*" onchange="document.getElementById('nombre_archivo_img2').value = this.files[0] ? this.files[0].name : 'Seleccionar archivo'">
          @error('imagen_2')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_imagen_3" class="text-base font-medium mb-2 block" style="color:#fff;">Imagen 3</label>
          <div class="flex gap-2 w-full">
            <input id="nombre_archivo_img3" type="text" readonly value="Seleccionar archivo" class="bg-white border text-sm flex-1 px-3 py-1 transition cursor-pointer" style="pointer-events: none; border-color:#99aab5; color:#23272a;">
            <button type="button" id="btn_subir_img3" class="btn-sec px-2 py-1 rounded-xl font-semibold transition flex-shrink-0" style="background:#99aab5; color:#23272a;" onclick="document.getElementById('producto_imagen_3').click()">
              <img src="/images/subir-flecha-arriba.png" alt="Subir" class="w-5 h-5 mx-auto" />
            </button>
          </div>
          <input type="file" name="imagen_3" id="producto_imagen_3" class="hidden" accept="image/*" onchange="document.getElementById('nombre_archivo_img3').value = this.files[0] ? this.files[0].name : 'Seleccionar archivo'">
          @error('imagen_3')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
        <div>
          <label for="producto_modelo_3d" class="text-base font-medium mb-2 block" style="color:#fff;">Modelo 3D (URL)</label>
          <input type="text" name="modelo_3d" id="producto_modelo_3d" placeholder="https://sketchfab.com/models/..." value="{{ old('modelo_3d') }}" class="bg-white border text-sm w-full px-3 py-1 transition @error('modelo_3d') border-red-500 @else border-gray-300 @enderror" style="color:#23272a;">
          @error('modelo_3d')
            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
          @enderror
        </div>
      </div>
      <div class="flex justify-center gap-4 mt-8 mb-4">
        <button type="submit" class="px-5 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Agregar Producto</button>
        <a href="{{ route('producto.listar') }}" class="px-2 py-2 rounded-xl font-medium text-sm transition flex items-center justify-center" style="background:#99aab5; color:#23272a;" title="Ver listado de productos">
          <img src="/images/archivos.png" alt="Listado" class="w-5 h-5" />
        </a>
      </div>
    </form>
  </div>
</section>
@endsection
