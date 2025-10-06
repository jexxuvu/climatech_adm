@extends('plantilla.base')

@section('titulo', 'Productos listar')

@section('contenido')

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 mx-4 mt-4">
        {{ session('success') }}
    </div>
@endif

@if(session('status'))
    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4 mx-4 mt-4">
        {{ session('status') }}
    </div>
@endif

<!-- Contador fijo de productos -->
<div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 mb-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-green-100 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg p-4 text-center">
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $productosActivos ?? 0 }}</div>
            <div class="text-sm text-green-700 dark:text-green-300">Productos Activos</div>
        </div>
        <div class="bg-red-100 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-4 text-center">
            <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $productosDescontinuados ?? 0 }}</div>
            <div class="text-sm text-red-700 dark:text-red-300">Productos Descontinuados</div>
        </div>
        <div class="bg-purple-100 dark:bg-purple-900 border border-purple-200 dark:border-purple-700 rounded-lg p-4 text-center">
            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $existenciaTotal ?? 0 }}</div>
            <div class="text-sm text-purple-700 dark:text-purple-300">Existencia Total</div>
        </div>
        <div class="bg-blue-100 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4 text-center">
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $productos->total() }}</div>
            <div class="text-sm text-blue-700 dark:text-blue-300">Total de Productos</div>
        </div>
    </div>
</div>

<div class="mb-4 flex justify-end">
  <a href="{{ route('producto.crear') }}" class="px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Agregar Nuevo</a>
</div>

<section class="bg-gray-50 dark:bg-gray-900 py-3 sm:py-5">
<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <div class="flex items-center justify-between flex-column flex-wrap md:flex-row space-y-4 md:space-y-0 pb-4 bg-white dark:bg-gray-900">
        <!-- Filtros -->
        <div class="flex flex-wrap gap-4 items-center">
            <!-- Campo de búsqueda -->
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                <input type="text" id="table-search-productos" class="block p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Buscar producto">
            </div>
            
            <!-- Filtro por Estado -->
            <div class="relative">
                <select id="filter-estado" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Todos los estados</option>
                    <option value="activo">Activo</option>
                    <option value="descontinuado">Descontinuado</option>
                </select>
            </div>
            
            <!-- Filtro por Marca -->
            <div class="relative">
                <select id="filter-marca" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Todas las marcas</option>
                    @foreach($marcas ?? [] as $marca)
                        <option value="{{ $marca->nombre }}">{{ $marca->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Filtro por Tipo -->
            <div class="relative">
                <select id="filter-tipo" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Todos los tipos</option>
                    @foreach($tipos ?? [] as $tipo)
                        <option value="{{ $tipo->nombre }}">{{ $tipo->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Botón limpiar filtros -->
            <button id="clear-filters" class="px-3 py-2 text-sm text-gray-600 bg-gray-200 border border-gray-300 rounded-lg hover:bg-gray-300 focus:ring-2 focus:ring-gray-300">
                Limpiar filtros
            </button>
        </div>
    </div>
    <!-- Tabla -->
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Descripción</th>
                <th class="px-4 py-3">Precio</th>
                <th class="px-4 py-3">Marca</th>
                <th class="px-4 py-3">Tipo</th>
                <th class="px-4 py-3">Subtipo</th>
                <th class="px-4 py-3">Presentación</th>
                <th class="px-4 py-3">Existencia</th>
                <th class="px-4 py-3">Descuento</th>
                <th class="px-4 py-3">Imagen 1</th>
                <th class="px-4 py-3">Imagen 2</th>
                <th class="px-4 py-3">Imagen 3</th>
                <th class="px-4 py-3">Modelo 3D</th>
                <th class="px-4 py-3">Estado</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $item)
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" 
                 data-estado="{{$item->estado}}"
                 data-marca="{{$item->marca->nombre}}"
                 data-tipo="{{$item->tipo->nombre}}"
                 data-search="{{strtolower($item->nombre . ' ' . $item->descripcion . ' ' . $item->marca->nombre . ' ' . $item->tipo->nombre . ' ' . $item->subtipo->nombre . ' ' . $item->presentacion->nombre)}}">
                <td class="px-4 py-3">{{$item->id}}</td>
                <td class="px-4 py-3">{{$item->nombre}}</td>
                <td class="px-4 py-3">{{$item->descripcion}}</td>
                <td class="px-4 py-3">{{$item->precio}}</td>
                <td class="px-4 py-3">{{$item->marca->nombre}}</td>
                <td class="px-4 py-3">{{$item->tipo->nombre}}</td>
                <td class="px-4 py-3">{{$item->subtipo->nombre}}</td>
                <td class="px-4 py-3">{{$item->presentacion->nombre}}</td>
                <td class="px-4 py-3">{{$item->existencia}}</td>
                <td class="px-4 py-3">{{$item->descuento}}</td> 
                <td class="px-4 py-3"><img src="{{$item->imagen_1}}" alt="{{$item->nombre}}" class="w-10 h-10 rounded-full"></td>
                <td class="px-4 py-3"><img src="{{$item->imagen_2}}" alt="{{$item->nombre}}" class="w-10 h-10 rounded-full"></td>
                <td class="px-4 py-3"><img src="{{$item->imagen_3}}" alt="{{$item->nombre}}" class="w-10 h-10 rounded-full"></td>
                <td class="px-4 py-3">
                    @if($item->modelo_3d)
                        <iframe title="Modelo 3D" frameborder="0" allowfullscreen mozallowfullscreen="true" webkitallowfullscreen="true" allow="autoplay; fullscreen; xr-spatial-tracking" xr-spatial-tracking execution-while-out-of-viewport execution-while-not-rendered web-share src="{{$item->modelo_3d}}" class="w-20 h-20"> </iframe>
                    @else
                        <span class="text-gray-400">Sin modelo</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    @if($item->estado == 'activo')
                        <span class="h-2.5 w-2.5 rounded-full bg-green-500 me-2 inline-block"></span> Activo
                    @else
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500 me-2 inline-block"></span> Descontinuado
                    @endif
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('producto.editar', $item->id) }}" class="text-blue-600 dark:text-blue-400 hover:underline mr-2">Editar</a>
                    <a href="{{ route('productos.mostrar', $item->id) }}" class="text-green-600 dark:text-green-400 hover:underline mr-2">Ver</a>
                    <a href="{{ route('productos.desactivarVista', $item->id) }}" class="text-red-600 dark:text-red-400 hover:underline ml-2">Desactivar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="flex items-center justify-between mt-4">
        <div class="text-sm text-gray-700 dark:text-gray-200">
            Mostrando
            <span class="font-semibold">{{ $productos->firstItem() }}</span>
            a
            <span class="font-semibold">{{ $productos->lastItem() }}</span>
            de
            <span class="font-semibold">{{ $productos->total() }}</span>
            resultados |
            Página <span class="font-semibold">{{ $productos->currentPage() }}</span>
            de <span class="font-semibold">{{ $productos->lastPage() }}</span>
        </div>
        <div>
            {{ $productos->links() }}
        </div>
    </div>
</div>
</section>

@endsection

@section('scripts')
<script src="{{ asset('js/producto-filters.js') }}"></script>
@endsection
