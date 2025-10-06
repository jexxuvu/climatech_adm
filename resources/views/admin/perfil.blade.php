@extends('plantilla.base')

@section('titulo', 'Mi Perfil - ClimaTech S.A. de C.V.')

@section('contenido')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8 justify-center">
        <!-- Panel Izquierdo: Foto y nombre -->
        <div class="bg-card rounded-lg shadow-lg p-6 flex flex-col items-center w-full md:w-1/3 mb-6 md:mb-0">
            <img src="{{ $admin->imagen ?? '/images/icon_admin.png' }}" class="w-72 h-72 rounded-full object-cover aspect-square border-4 border-[#7289da] mb-6 mt-8" alt="Foto de perfil">
            <h2 class="text-2xl font-bold text-white mb-1">{{ $admin->usuario }}</h2>
            <p class="text-gray-300 mb-2">{{ $admin->nombres }} {{ $admin->apellidos }}</p>
            @php
                $rolColor = $admin->rol === 'admin' ? 'bg-green-200 text-green-800' : 'bg-blue-200 text-blue-800';
                $rolTexto = $admin->rol === 'admin' ? 'Administrador' : ucfirst($admin->rol);
                $estadoColor = $admin->estado === 'activo' ? 'bg-green-200 text-green-800' : ($admin->estado === 'suspension' ? 'bg-yellow-200 text-yellow-800' : 'bg-red-200 text-red-800');
                $estadoTexto = $admin->estado === 'activo' ? 'Activo' : ($admin->estado === 'suspension' ? 'Suspensión' : 'Baja');
            @endphp
            <span class="text-base px-5 py-2 rounded-full font-semibold {{ $rolColor }} mb-3">{{ $rolTexto }}</span>
            <span class="text-base px-5 py-2 rounded-full font-semibold {{ $estadoColor }}">{{ $estadoTexto }}</span>
        </div>
        <!-- Panel Derecho: Formulario -->
        <div class="bg-card rounded-lg shadow-lg p-6 w-full md:w-2/3">
            <h3 class="text-xl font-semibold text-white mb-6">Información Personal</h3>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('admin.perfil.actualizar') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-white mb-2">Usuario</label>
                        <div class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">{{ $admin->usuario }}</div>
                    </div>
                    <div>
                        <label for="nombres" class="block text-sm font-medium text-white mb-2">Nombres</label>
                        <input type="text" id="nombres" name="nombres" value="{{ $admin->nombres }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500" required>
                    </div>
                    <div>
                        <label for="apellidos" class="block text-sm font-medium text-white mb-2">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ $admin->apellidos }}" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-white mb-2">Rol</label>
                        <div class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">{{ $rolTexto }}</div>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-white mb-2">Actualizar Foto de Perfil</label>
                        <input type="file" name="imagen" accept="image/*" class="block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#7289da] file:text-white hover:file:bg-[#99aab5] mb-2" />
                    </div>
                </div>
                <div class="mt-8">
                    <h4 class="text-lg font-semibold text-white mb-4">Cambiar Contraseña (Opcional)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="contrasena_actual" class="block text-sm font-medium text-white mb-2">Contraseña Actual</label>
                            <input type="password" id="contrasena_actual" name="contrasena_actual" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label for="nueva_contrasena" class="block text-sm font-medium text-white mb-2">Nueva Contraseña</label>
                            <input type="password" id="nueva_contrasena" name="nueva_contrasena" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                    <p class="text-sm text-gray-400 mt-2">Deja en blanco si no quieres cambiar la contraseña</p>
                </div>
                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('admin.dashboard') }}" class="btn-sec px-6 py-2 rounded-lg font-medium">Cancelar</a>
                    <button type="submit" class="btn-main px-6 py-2 rounded-lg font-medium">Actualizar Perfil</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 