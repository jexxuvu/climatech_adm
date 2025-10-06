@extends('plantilla.base')

@section('titulo', 'Users listar')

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

<section class="bg-gray-50 dark:bg-gray-900 py-3 sm:py-5">
<div class="mb-4 flex justify-end">
  <a href="{{ route('user.crear') }}" class="px-4 py-2 rounded-xl font-medium text-sm transition" style="background:#7289da; color:#fff;">Agregar Nuevo</a>
</div>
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
                <input type="text" id="table-search-users" class="block p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Buscar usuario">
            </div>
            
            <!-- Filtro por Estado -->
            <div class="relative">
                <select id="filter-estado" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Todos los estados</option>
                    <option value="activo">Activo</option>
                    <option value="baja">Baja</option>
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
                <th class="px-4 py-3">Avatar</th>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Apellido Paterno</th>
                <th class="px-4 py-3">Apellido Materno</th>
                <th class="px-4 py-3">Teléfono</th>
                <th class="px-4 py-3">País</th>
                <th class="px-4 py-3">Estado/Provincia</th>
                <th class="px-4 py-3">Ciudad</th>
                <th class="px-4 py-3">Calle</th>
                <th class="px-4 py-3">Número Exterior</th>
                <th class="px-4 py-3">Localidad</th>
                <th class="px-4 py-3">Código Postal (CCP)</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Contraseña</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $item)
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" 
                data-estado="{{$item->estado}}"
                data-search="{{strtolower($item->name . ' ' . $item->apellido_paterno . ' ' . $item->apellido_materno . ' ' . $item->email)}}">
                <td class="px-4 py-3">
                  <img src="/{{ $item->imagen ?? 'storage/imagenes/users/user_default.png' }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover mx-auto">
                </td>
                <td class="px-4 py-3">{{$item->id}}</td>
                <td class="px-4 py-3">{{$item->name}}</td>
                <td class="px-4 py-3">{{$item->apellido_paterno}}</td>
                <td class="px-4 py-3">{{$item->apellido_materno}}</td>
                <td class="px-4 py-3">{{$item->telefono}}</td>
                <td class="px-4 py-3">{{$item->pais}}</td>
                <td class="px-4 py-3">{{$item->estado_dir}}</td>
                <td class="px-4 py-3">{{$item->ciudad}}</td>
                <td class="px-4 py-3">{{$item->calle}}</td>
                <td class="px-4 py-3">{{$item->numero_exterior}}</td>
                <td class="px-4 py-3">{{$item->localidad}}</td>
                <td class="px-4 py-3">{{$item->ccp}}</td>
                <td class="px-4 py-3">{{$item->email}}</td>
                <td class="px-4 py-3">{{$item->password}}</td>
                <td class="px-4 py-3">
                    @if($item->estado == 'activo')
                        <span class="h-2.5 w-2.5 rounded-full bg-green-500 me-2 inline-block"></span> Activo
                    @else
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500 me-2 inline-block"></span> Baja
                    @endif
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('user.editar', $item->id) }}" class="text-blue-600 dark:text-blue-400 hover:underline mr-2">Editar</a>
                    <a href="{{ route('users.mostrar', $item->id) }}" class="text-green-600 dark:text-green-400 hover:underline mr-2">Ver</a>
                    <a href="{{ url('/users/desactivar/' . $item->id) }}" class="text-red-600 dark:text-red-400 hover:underline ml-2">Desactivar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('js/user-filters.js') }}"></script>
@endsection
