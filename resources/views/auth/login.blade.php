@extends('plantilla.base')

@section('titulo', 'Iniciar Sesión - ClimaTech S.A. de C.V.')

@section('contenido')
<div class="min-h-screen flex items-center justify-center py-10">
    <div class="w-full max-w-md min-w-[320px] py-12 px-8 login-container rounded-2xl">
        <!-- Logo y título -->
        <div class="mb-8 text-center">
            <div class="flex justify-center mb-4">
                <img src="/images/IMG_0567.png" class="h-16" alt="Logo Pincel Mágico" />
            </div>
            <h1 class="text-2xl font-bold mb-2 text-main">ClimaTech S.A. de C.V.</h1>
            <h2 class="text-xl font-semibold mb-2 text-main">Iniciar Sesión</h2>
            <div class="w-16 h-1 mx-auto mb-8" style="background:#7289da; border-radius: 4px;"></div>
        </div>

@if ($errors->any())
    <div class="mb-6 flex flex-col items-center justify-center">
        <div class="text-center px-4 py-3 rounded-lg" style="background:#fee2e2; border:1px solid #dc2626;">
            <h3 class="font-bold text-lg mb-1" style="color:#dc2626;">Error al iniciar sesión</h3>
            @foreach ($errors->all() as $err)
                <div class="text-sm" style="color:#b91c1c;">{{$err}}</div>
            @endforeach
        </div>
    </div>
@endif

        <!-- Formulario de login -->
        <form action="/admins/auth/in" method="POST" class="w-full">
            @csrf
            <div class="space-y-6">
                <div>
                    <label for="usuario" class="text-base font-medium mb-2 block text-main">Usuario</label>
                    <input type="text" 
                           id="usuario" 
                           name="usuario" 
                           class="input-field border text-sm w-full px-3 py-2 transition rounded-lg" 
                           placeholder="Ingresa tu usuario" 
                           required>
                </div>
                
                <div>
                    <label for="contrasena" class="text-base font-medium mb-2 block text-main">Contraseña</label>
                    <input type="password" 
                           id="contrasena" 
                           name="contrasena" 
                           class="input-field border text-sm w-full px-3 py-2 transition rounded-lg" 
                           placeholder="Ingresa tu contraseña" 
                           required>
                </div>
                

            </div>
            
            <div class="flex justify-center mt-8">
                <button type="submit" 
                        class="btn-main px-8 py-3 rounded-xl font-medium text-sm transition w-full">
                    Iniciar Sesión
                </button>
            </div>
        </form>

        <!-- Información adicional -->
        <div class="mt-8 text-center">
            <p class="text-sm text-main opacity-75">
                Sistema de Administración ClimaTech S.A. de C.V.
            </p>
        </div>
    </div>
</div>
@endsection



