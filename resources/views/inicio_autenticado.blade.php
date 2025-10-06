@extends('plantilla.base')

@section('titulo', 'Welcome - ClimaTech')

@section('contenido')
<div class="container mx-auto px-4 py-8">
    <!-- Mensaje de bienvenida -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">
            ¡Bienvenido, {{ Auth::guard('admin')->user()->nombres }} {{ Auth::guard('admin')->user()->apellidos }}!
        </h1>
        <p class="text-gray-300">Panel de administración de ClimaTech</p>
    </div>

    <!-- Gráfica de ventas por meses -->
    <div class="bg-card rounded-lg shadow-lg p-6 mb-8">
        <h2 class="text-xl font-semibold text-white mb-4">Ventas por Mes</h2>
        <div class="h-64">
            <canvas id="ventasChart"></canvas>
        </div>
    </div>

    <!-- Tabla rápida de administradores -->
    <div class="bg-card rounded-lg shadow-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-white">Supervisores Activos</h2>
            <a href="{{ route('admin.listar') }}" class="btn-main px-4 py-2 rounded-lg text-sm">
                Ver todos
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-white">
                <thead class="text-xs uppercase bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">Usuario</th>
                        <th scope="col" class="px-6 py-3">Nombres</th>
                        <th scope="col" class="px-6 py-3">Apellidos</th>
                        <th scope="col" class="px-6 py-3">Rol</th>
                        <th scope="col" class="px-6 py-3">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                    <tr class="border-b border-gray-600 hover:bg-gray-700">
                        <td class="px-6 py-4">{{ $admin->usuario }}</td>
                        <td class="px-6 py-4">{{ $admin->nombres }}</td>
                        <td class="px-6 py-4">{{ $admin->apellidos }}</td>
                        <td class="px-6 py-4">{{ $admin->rol }}</td>
                        <td class="px-6 py-4">
                            @if($admin->estado == 'activo')
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Activo</span>
                            @elseif($admin->estado == 'suspension')
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Suspensión</span>
                            @elseif($admin->estado == 'baja')
                                <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Baja</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded">Desconocido</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js para las gráficas -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('ventasChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($meses) !!},
            datasets: [{
                label: 'Ventas ($)',
                data: {!! json_encode($ventas) !!},
                borderColor: '#7289da',
                backgroundColor: 'rgba(114, 137, 218, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#fff'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#fff'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                },
                y: {
                    ticks: {
                        color: '#fff'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                }
            }
        }
    });
});
</script>
@endsection 