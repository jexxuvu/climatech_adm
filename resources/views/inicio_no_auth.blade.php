@extends('plantilla.base')

@section('titulo', 'Inicio | Panel de Control')

@section('contenido')
<div class="min-h-[70vh] flex items-center justify-center py-10">
    <div class="w-full max-w-5xl flex flex-col md:flex-row bg-[#23272a] rounded-2xl overflow-hidden shadow-lg">
        <!-- Sección informativa -->
        <div class="md:w-1/2 p-8 flex flex-col justify-center">
            <h1 class="text-3xl font-bold mb-4 text-white">Bienvenido al Panel de Control de ClimaTech S.A. de C.V.</h1>
            <hr class="mb-4 border-[#7289da]">
            <p class="text-white text-base mb-2">
                Este panel de administración te permite gestionar de manera eficiente los productos, pedidos, clientes y toda la información relevante de la tienda ClimaTech. Desde aquí podrás agregar, editar y eliminar registros, así como supervisar el estado de los pedidos y mantener actualizada la base de datos de la tienda.
            </p>
            <p class="text-white text-base mb-2">
                Utiliza las opciones del menú superior para navegar entre las diferentes secciones del sistema. Recuerda que solo los administradores autorizados pueden acceder a este panel. Si tienes algún problema con tu cuenta, contacta al administrador principal.
            </p>
    
        </div>
        <!-- Imagen lateral -->
        <div class="md:w-1/2 flex items-center justify-center">
            <div class="bg-[#23272a]/80 rounded-xl shadow-lg border border-[#7289da] p-8 w-full h-full flex items-center justify-center">
                <img src="/images/fondo_inicio_auth2.jpg" alt="Fondo Panel" class="object-cover w-full h-full rounded-xl">
            </div>
        </div>
    </div>
</div>
@endsection 