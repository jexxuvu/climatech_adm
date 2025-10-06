@extends('plantilla.base')

@section('titulo', 'Pedidos listar')

@section('contenido')

<!-- Contador fijo de pedidos -->
<div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 mb-6">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-7 gap-4">
        <!-- Pendiente -->
        <div class="bg-yellow-100 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4 text-center">
            <div class="flex items-center justify-center mb-2">
                <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $pedidosPendientes ?? 0 }}</div>
            <div class="text-sm text-yellow-700 dark:text-yellow-300">Pendientes</div>
        </div>
        
        <!-- Pagado -->
        <div class="bg-green-100 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg p-4 text-center">
            <div class="flex items-center justify-center mb-2">
                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
            </div>
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $pedidosPagados ?? 0 }}</div>
            <div class="text-sm text-green-700 dark:text-green-300">Pagados</div>
        </div>
        
        <!-- Enviado -->
        <div class="bg-blue-100 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4 text-center">
            <div class="flex items-center justify-center mb-2">
                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
            </div>
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $pedidosEnviados ?? 0 }}</div>
            <div class="text-sm text-blue-700 dark:text-blue-300">Enviados</div>
        </div>
        
        <!-- Entregado -->
        <div class="bg-purple-100 dark:bg-purple-900 border border-purple-200 dark:border-purple-700 rounded-lg p-4 text-center">
            <div class="flex items-center justify-center mb-2">
                <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $pedidosEntregados ?? 0 }}</div>
            <div class="text-sm text-purple-700 dark:text-purple-300">Entregados</div>
        </div>
        
        <!-- Cancelado -->
        <div class="bg-red-100 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-4 text-center">
            <div class="flex items-center justify-center mb-2">
                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $pedidosCancelados ?? 0 }}</div>
            <div class="text-sm text-red-700 dark:text-red-300">Cancelados</div>
        </div>
        
        <!-- Rembolso -->
        <div class="bg-orange-100 dark:bg-orange-900 border border-orange-200 dark:border-orange-700 rounded-lg p-4 text-center">
            <div class="flex items-center justify-center mb-2">
                <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
            </div>
            <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $pedidosRembolso ?? 0 }}</div>
            <div class="text-sm text-orange-700 dark:text-orange-300">Rembolsos</div>
        </div>
        
        <!-- Total -->
        <div class="bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg p-4 text-center">
            <div class="flex items-center justify-center mb-2">
                <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <div class="text-2xl font-bold text-gray-600 dark:text-gray-400">{{ $pedidos->total() }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300">Total</div>
        </div>
    </div>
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
                <input type="text" id="table-search-pedidos" class="block p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" placeholder="Buscar pedido">
            </div>
            
            <!-- Filtro por Estado -->
            <div class="relative">
                <select id="filter-estado" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Todos los estados</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="pagado">Pagado</option>
                    <option value="enviado">Enviado</option>
                    <option value="entregado">Entregado</option>
                    <option value="cancelado">Cancelado</option>
                    <option value="rembolso">Rembolso</option>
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
                <th class="px-4 py-3">Cliente</th>
                <th class="px-4 py-3">Fecha</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Estado</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedidos as $item)
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600" 
                data-estado="{{$item->estado}}"
                data-search="{{strtolower($item->id . ' ' . ($item->cliente ? $item->cliente->name . ' ' . $item->cliente->apellido_paterno . ' ' . $item->cliente->apellido_materno : '') . ' ' . $item->fecha . ' ' . $item->total)}}">
                <td class="px-4 py-3">{{$item->id}}</td>
                <td class="px-4 py-3">{{$item->cliente ? $item->cliente->name . ' ' . $item->cliente->apellido_paterno . ' ' . $item->cliente->apellido_materno : $item->cliente_id}}</td>
                <td class="px-4 py-3">{{$item->fecha}}</td>
                <td class="px-4 py-3">{{$item->total}}</td>
                <td class="px-4 py-3">{{$item->estado}}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('pedido.mostrar', $item->id) }}" class="text-green-600 dark:text-green-400 hover:underline mr-2">Ver</a>
                    @if($item->estado !== 'cancelado' && $item->estado !== 'rembolso')
                        <a href="{{ route('pedido.rembolsarVista', $item->id) }}" class="text-orange-600 dark:text-orange-400 hover:underline ml-2">Rembolsar</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="flex items-center justify-between mt-4">
        <div class="text-sm text-gray-700 dark:text-gray-200">
            Mostrando
            <span class="font-semibold">{{ $pedidos->firstItem() }}</span>
            a
            <span class="font-semibold">{{ $pedidos->lastItem() }}</span>
            de
            <span class="font-semibold">{{ $pedidos->total() }}</span>
            resultados |
            Página <span class="font-semibold">{{ $pedidos->currentPage() }}</span>
            de <span class="font-semibold">{{ $pedidos->lastPage() }}</span>
        </div>
        <div>
            {{ $pedidos->links() }}
        </div>
    </div>
</div>
</section>
@endsection

@section('scripts')
<script src="{{ asset('js/pedido-filters.js') }}"></script>
@endsection


