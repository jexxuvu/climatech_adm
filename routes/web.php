<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PresentacionController;
use App\Http\Controllers\SubtipoController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
    return view('inicio_no_auth');
})->name('inicio');

//Route::view('/plantilla', '/plantilla/base')->name('inicio');
//Route::view('/admin/crear', '/admins/crear')->name('admin.crear');
//Route::view('/admin/listar','/admins/listar')->name('admin.listar');

//Route::view('/marca/crear', '/marcas/crear')->name('marca.crear');
//Route::view('/marca/listar','/marcas/listar')->name('marca.listar');

//Route::view('/pedido/crear', '/pedidos/crear')->name('pedido.crear');
//Route::view('/pedido/listar','/pedidos/listar')->name('pedido.listar');

//Route::view('/presentacion/crear','/presentaciones/crear')->name('presentacion.crear');
//Route::view('/presentacion/listar','presentaciones/listar')->name('presentacion.listar');

//Route::view('/producto/crear', '/productos/crear')->name('producto.crear');
//Route::view('/producto/listar','/productos/listar')->name('producto.listar');

//Route::view('/subtipo/crear','/subtipos/crear')->name('subtipo.crear');
//Route::view('/subtipo/listar','/subtipos/listar')->name('subtipo.listar');

//Route::view('/tipo/crear','/tipos/crear')->name('tipo.crear');
//Route::view('/tipo/listar','/tipos/listar')->name('tipo.listar');

//Route::view('/user/crear','/users/crear')->name('user.crear');
//Route::view('/user/listar','/users/listar')->name('user.listar');

Route::get('/admins/auth/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admins/auth/in', [AdminAuthController::class, 'in'])->name('admin.in');
Route::get('/admins/auth/out', [AdminAuthController::class, 'out'])->name('admin.out');

Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Rutas de perfil
    Route::get('/admin/perfil', [AdminController::class, 'perfil'])->name('admin.perfil');
    Route::put('/admin/perfil/actualizar', [AdminController::class, 'actualizarPerfil'])->name('admin.perfil.actualizar');
    
    Route::get('/admins/crear', [AdminController::class, 'formulario'])->name('admin.crear');
    Route::get('/admins/listar', [AdminController::class, 'registros'])->name('admin.listar');
    Route::post('/admins/guardar',[AdminController::class,'guardar']) ->name('admin.guardar');
    Route::get('/admins/editar/{id}',[AdminController::class,'editar'])->name('admin.editar');
    Route::put('/admins/actualizar/{id}',[AdminController::class,'actualizar'])->name('admin.actualizar');
    Route::get('/admins/mostrar/{id}',[AdminController::class,'mostrar'])->name('admin.mostrar');
    Route::put('/admins/desactivar/{id}',[AdminController::class,'desactivar'])->name('admin.desactivar');

    Route::get('/marcas/crear', [MarcaController::class, 'formulario'])->name('marca.crear');
    Route::get('/marcas/listar', [MarcaController::class, 'registros'])->name('marca.listar');
    Route::post('/marcas/guardar',[MarcaController::class,'guardar'])->name('marca.guardar');
    Route::get('/marcas/editar/{id}',[MarcaController::class,'editar'])->name('marca.editar');
    Route::put('/marcas/actualizar/{id}',[MarcaController::class,'actualizar'])->name('marca.actualizar');
    Route::get('/marcas/mostrar/{id}', [MarcaController::class, 'mostrar'])->name('marcas.mostrar');
    Route::put('/marcas/desactivar/{id}', [MarcaController::class, 'desactivar'])->name('marcas.desactivar');

    Route::get('/productos/crear', [ProductoController::class, 'formulario'])->name('producto.crear');
    Route::get('/productos/listar', [ProductoController::class, 'registros'])->name('producto.listar');
    Route::post('/productos/guardar',[ProductoController::class,'guardar'])->name('producto.guardar');
    Route::get('/productos/editar/{id}',[ProductoController::class,'editar'])->name('producto.editar');
    Route::put('/productos/actualizar/{id}',[ProductoController::class,'actualizar'])->name('producto.actualizar');
    Route::get('/productos/mostrar/{id}', [ProductoController::class, 'mostrar'])->name('productos.mostrar');
    Route::put('/productos/desactivar/{id}', [ProductoController::class, 'desactivar'])->name('productos.desactivar');
    Route::get('/productos/desactivar/{id}', [ProductoController::class, 'desactivarVista'])->name('productos.desactivarVista');

    Route::get('/pedidos/listar', [PedidoController::class, 'registros'])->name('pedido.listar');
    Route::get('/pedidos/mostrar/{id}', [PedidoController::class, 'mostrar'])->name('pedido.mostrar');
    Route::get('/pedidos/rembolsar/{id}', [PedidoController::class, 'rembolsarVista'])->name('pedido.rembolsarVista');
    Route::post('/pedidos/rembolsar/{id}', [PedidoController::class, 'rembolsarAccion'])->name('pedido.rembolsarAccion');

    Route::get('/presentaciones/crear', [PresentacionController::class, 'formulario'])->name('presentacion.crear');
    Route::get('/presentaciones/listar', [PresentacionController::class, 'registros'])->name('presentacion.listar');
    Route::post('/presentaciones/guardar',[PresentacionController::class,'guardar'])->name('presentacion.guardar');
    Route::get('/presentaciones/editar/{id}',[PresentacionController::class,'editar'])->name('presentacion.editar');
    Route::put('/presentaciones/actualizar/{id}',[PresentacionController::class,'actualizar'])->name('presentacion.actualizar');
    Route::get('/presentaciones/mostrar/{id}', [PresentacionController::class, 'mostrar'])->name('presentaciones.mostrar');
    Route::put('/presentaciones/desactivar/{id}', [PresentacionController::class, 'desactivar'])->name('presentaciones.desactivar');

    Route::get('/subtipos/crear', [SubtipoController::class, 'formulario'])->name('subtipo.crear');
    Route::get('/subtipos/listar', [SubtipoController::class, 'registros'])->name('subtipo.listar');
    Route::post('/subtipos/guardar',[SubtipoController::class,'guardar'])->name('subtipo.guardar');
    Route::get('/subtipos/editar/{id}',[SubtipoController::class,'editar'])->name('subtipo.editar');
    Route::put('/subtipos/actualizar/{id}',[SubtipoController::class,'actualizar'])->name('subtipo.actualizar');
    Route::get('/subtipos/mostrar/{id}', [SubtipoController::class, 'mostrar'])->name('subtipos.mostrar');
    Route::put('/subtipos/desactivar/{id}', [SubtipoController::class, 'desactivar'])->name('subtipos.desactivar');

    Route::get('/tipos/crear', [TipoController::class, 'formulario'])->name('tipo.crear');
    Route::get('/tipos/listar', [TipoController::class, 'registros'])->name('tipo.listar');
    Route::post('/tipos/guardar',[TipoController::class,'guardar'])->name('tipo.guardar');
    Route::get('/tipos/editar/{id}',[TipoController::class,'editar'])->name('tipo.editar');
    Route::put('/tipos/actualizar/{id}',[TipoController::class,'actualizar'])->name('tipo.actualizar');
    Route::get('/tipos/mostrar/{id}', [TipoController::class, 'mostrar'])->name('tipos.mostrar');
    Route::put('/tipos/desactivar/{id}', [TipoController::class, 'desactivar'])->name('tipos.desactivar');

    Route::get('/users/crear', [UserController::class, 'formulario'])->name('user.crear');
    Route::get('/users/listar', [UserController::class, 'registros'])->name('user.listar');
    Route::post('/users/guardar',[UserController::class,'guardar'])->name('user.guardar');
    Route::get('/users/editar/{id}',[UserController::class,'editar'])->name('user.editar');
    Route::put('/users/actualizar/{id}',[UserController::class,'actualizar'])->name('user.actualizar');
    Route::get('/users/mostrar/{id}', [UserController::class, 'mostrar'])->name('users.mostrar');
    Route::put('/users/desactivar/{id}', [UserController::class, 'desactivar'])->name('users.desactivar');
    Route::get('/users/desactivar/{id}', [UserController::class, 'desactivarVista'])->name('users.desactivarVista');
    Route::get('/admins/desactivar/{id}', [AdminController::class, 'desactivarVista'])->name('admin.desactivarVista');
    Route::get('/marcas/desactivar/{id}', [MarcaController::class, 'desactivarVista'])->name('marcas.desactivarVista');
    Route::get('/tipos/desactivar/{id}', [TipoController::class, 'desactivarVista'])->name('tipos.desactivarVista');
    Route::get('/subtipos/desactivar/{id}', [SubtipoController::class, 'desactivarVista'])->name('subtipos.desactivarVista');
    Route::get('/presentaciones/desactivar/{id}', [PresentacionController::class, 'desactivarVista'])->name('presentaciones.desactivarVista');
});

