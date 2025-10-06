<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <title>@yield('titulo')</title>
    <link rel="icon" type="image/png" href="/images/IMG_0567.png">
    <style>
        body {
            background-color: #23272a;
        }
        .bg-navbar {
            background-color: #2c2f33 !important;
        }
        .bg-card {
            background-color: #2c2f33 !important;
        }
        .text-main {
            color: #fff !important;
        }
        .border-card {
            border-color: #99aab5 !important;
        }
        .btn-main {
            background-color: #7289da !important;
            color: #fff !important;
        }
        .btn-main:hover {
            background-color: #99aab5 !important;
            color: #23272a !important;
        }
        .btn-sec {
            background-color: #99aab5 !important;
            color: #23272a !important;
        }
        .btn-sec:hover {
            background-color: #7289da !important;
            color: #fff !important;
        }
        .navbar-link {
            color: #fff !important;
        }
        .navbar-link:hover, .navbar-link.active {
            color: #7289da !important;
        }
        .footer-link {
            color: #fff !important;
        }
        .footer-link:hover {
            color: #7289da !important;
        }
    </style>
</head>

<body>

<nav class="bg-navbar border-b border-card">
  <div class="max-w-screen-xl flex items-center justify-between mx-auto p-2">
    <a href="" class="flex items-center space-x-2 rtl:space-x-reverse">
      <img src="/images/IMG_0567.png" class="h-8" alt="Logo" />
      <span class="self-center text-2xl font-semibold whitespace-nowrap text-white">ClimaTech</span>
    </a>
    <div class="flex items-center space-x-6">
             <div class="hidden md:flex items-center space-x-2">
         @auth('admin')
           <a href="{{ route('admin.dashboard') }}" class="navbar-link font-semibold">Inicio</a>
                       <a href="{{ route('admin.crear') }}" class="navbar-link">Administradores</a>
            <a href="{{ route('user.crear') }}" class="navbar-link">Clientes</a>
            <a href="{{ route('producto.listar') }}" class="navbar-link">Productos</a>
            <a href="{{ route('pedido.listar') }}" class="navbar-link">Pedidos</a>
            <a href="{{ route('marca.listar') }}" class="navbar-link">Marcas</a>
            <a href="{{ route('tipo.listar') }}" class="navbar-link">Tipos</a>
            <a href="{{ route('subtipo.listar') }}" class="navbar-link">Subtipos</a>
            <a href="{{ route('presentacion.listar') }}" class="navbar-link">Presentación</a>
         @else
           <a href="{{ route('inicio') }}" class="navbar-link font-semibold">Inicio</a>
         @endauth
      </div>
      @auth('admin')
        <button type="button" class="flex text-sm bg-white rounded-full focus:ring-4 focus:ring-purple-200" id="user-menu-button" aria-expanded="false" data-dropdown-toggle="user-dropdown" data-dropdown-placement="bottom">
          <span class="sr-only">Open user menu</span>
          <img class="w-8 h-8 rounded-full" src="{{ Auth::guard('admin')->user()->imagen ?? '/images/icon_admin.png' }}" alt="user photo">
        </button>
        <!-- Dropdown menu -->
        <div class="z-50 hidden my-4 text-base list-none bg-card divide-y divide-gray-100 rounded-lg shadow-sm border-card border" id="user-dropdown">
          <div class="px-4 py-3">
            <span class="block text-sm text-main">{{ Auth::guard('admin')->user()->usuario }}</span>
            <span class="block px-4 py-2 text-sm text-[#83b6fb] hover:bg-[#83b6fb]">{{ Auth::guard('admin')->user()->email ?? '' }}</span>
          </div>
          <ul class="py-2" aria-labelledby="user-menu-button">
            <li>
              <a href="{{ route('admin.perfil') }}" class="block px-4 py-2 text-sm text-main hover:bg-[#7dcea0]">Perfil</a>
            </li>
            <li>
              <a href="{{ route('admin.out') }}" class="block px-4 py-2 text-sm text-main hover:bg-[#7dcea0]">Salir</a>
            </li>
          </ul>
        </div>
      @else
        <a href="{{ route('admin.login') }}" class="btn-main px-4 py-2 rounded-lg font-medium text-sm">Iniciar sesión</a>
      @endauth
    </div>
  </div>
</nav>

    @yield('contenido')

<footer class="bg-navbar rounded-lg shadow-sm border-t border-card mt-14">
    <div class="w-full max-w-screen-xl mx-auto p-4 md:py-8">
        <div class="sm:flex sm:items-center sm:justify-between">
            <a href="" class="flex items-center mb-4 sm:mb-0 space-x-3 rtl:space-x-reverse">
                <img src="/images/IMG_0567.png" class="h-8" alt="Logo" />
                <span class="self-center text-2xl font-semibold whitespace-nowrap text-white">ClimaTech S.A. de C.V.</span>
            </a>
            <ul class="flex flex-wrap items-center mb-6 text-sm font-medium footer-link sm:mb-0">
            </ul>
        </div>
        <hr class="my-6 border-card sm:mx-auto lg:my-8" />
        <span class="block text-sm text-white sm:text-center">© 2024 <a href="https://flowbite.com/" class="footer-link hover:underline">Guardia Nocturna.</a> Todos los derechos reservados.</span>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="{{ asset('js/filtros.js') }}"></script>
    @yield('scripts')

</body>

</html>