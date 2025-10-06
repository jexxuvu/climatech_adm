<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function registros()
    {
        $administradores = Admin::orderBy('created_at', 'desc')->paginate(15);
        return view("/admins/listar")->with("admins", $administradores);
    }
    
    public function formulario()
    {
        // Conteo de administradores por estado
        $adminsActivos = Admin::where('estado', 'activo')->count();
        $adminsSuspendidos = Admin::where('estado', 'suspension')->count();
        $adminsBaja = Admin::where('estado', 'baja')->count();
        
        return view("/admins/crear")->with([
            "adminsActivos" => $adminsActivos,
            "adminsSuspendidos" => $adminsSuspendidos,
            "adminsBaja" => $adminsBaja
        ]);
    }

    public function guardar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'usuario' => 'required|string|max:255|unique:admins',
            'contrasena' => [
                'required',
                'string',
                'min:4',
                'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'
            ],
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'rol' => 'required|in:maestro,supervisor,operador',
            'estado' => 'required|in:activo,suspension,baja',
            'imagen' => 'nullable',
        ], [
            'usuario.required' => 'El nombre de usuario es obligatorio.',
            'usuario.max' => 'El nombre de usuario no debe superar los 255 caracteres.',
            'usuario.unique' => 'Este nombre de usuario ya existe.',
            'contrasena.required' => 'La contraseña es obligatoria.',
            'contrasena.min' => 'La contraseña debe tener al menos 4 caracteres.',
            'contrasena.regex' => 'La contraseña debe contener al menos una letra y un número.',
            'nombres.required' => 'Los nombres son obligatorios.',
            'nombres.max' => 'Los nombres no deben superar los 255 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.max' => 'Los apellidos no deben superar los 255 caracteres.',
            'rol.required' => 'El rol es obligatorio.',
            'rol.in' => 'El rol debe ser maestro, supervisor o operador.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo, suspensión o baja.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $administrador = new Admin();
        $administrador->usuario= $request->usuario;
        $administrador->contrasena= Hash::make($request->contrasena);
        $administrador->nombres=$request->nombres;
        $administrador->apellidos=$request->apellidos;
        $administrador->imagen='/storage/imagenes/administradores/admin_default.png';
        $administrador->rol=$request->rol;
        $administrador->estado=$request->estado;

        $administrador->save();

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'admin_'.$administrador->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/administradores', $nombreImagen,'public');
            $administrador->imagen="/storage/".$ruta;
        }

        $administrador->save();
        return redirect("/admins/listar")->with("status", 'Administrador guardado exitosamente');
    }

    public function editar($id){
        $administrador = Admin::find($id);
        return view("/admins/editar")->with("admin",$administrador);
    }

    public function actualizar(Request $request, $id){
        $administrador = Admin::find($id);
        
        $validator = Validator::make($request->all(), [
            'usuario' => 'required|string|max:255|unique:admins,usuario,'.$id,
            'contrasena' => [
                'nullable',
                'string',
                'min:4',
                'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'
            ],
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'rol' => 'required|in:maestro,supervisor,operador',
            'estado' => 'required|in:activo,suspension,baja',
            'imagen' => 'nullable',
        ], [
            'usuario.required' => 'El nombre de usuario es obligatorio.',
            'usuario.max' => 'El nombre de usuario no debe superar los 255 caracteres.',
            'usuario.unique' => 'Este nombre de usuario ya existe.',
            'contrasena.min' => 'La contraseña debe tener al menos 4 caracteres.',
            'contrasena.regex' => 'La contraseña debe contener al menos una letra y un número.',
            'nombres.required' => 'Los nombres son obligatorios.',
            'nombres.max' => 'Los nombres no deben superar los 255 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.max' => 'Los apellidos no deben superar los 255 caracteres.',
            'rol.required' => 'El rol es obligatorio.',
            'rol.in' => 'El rol debe ser maestro, supervisor o operador.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo, suspensión o baja.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $administrador->nombres = $request->nombres;
        $administrador->apellidos = $request->apellidos;

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'admin_'.$administrador->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/administradores', $nombreImagen,'public');
            $administrador->imagen="/storage/".$ruta;
        }
        $administrador->rol = $request->rol;
        $administrador->estado = $request->estado;
        if (!empty($request->contrasena)) {
            $administrador->contrasena =Hash::make($request->contrasena);
        }

        $administrador->save();

        return redirect("/admins/listar")->with("success","Administrador actualizado exitosamente");
    }

    public function mostrar($id)
    {
        $admin = Admin::find($id);
        return view('/admins/mostrar')->with('admin', $admin);
    }

    public function desactivar($id)
    {
        $admin = Admin::find($id);
        $admin->estado = 'baja';
        $admin->save();
        return redirect('/admins/listar')->with('success', 'Administrador desactivado exitosamente');
    }

    public function desactivarVista($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admins.desactivar', compact('admin'));
    }

    public function perfil()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.perfil')->with('admin', $admin);
    }

    public function actualizarPerfil(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        $validator = Validator::make($request->all(), [
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'contrasena_actual' => 'nullable|string',
            'nueva_contrasena' => 'nullable|string|min:4|regex:/^(?=.*[A-Za-z])(?=.*\d).+$/',
            'imagen' => 'nullable',
        ], [
            'nombres.required' => 'Los nombres son obligatorios.',
            'nombres.max' => 'Los nombres no deben superar los 255 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.max' => 'Los apellidos no deben superar los 255 caracteres.',
            'nueva_contrasena.min' => 'La nueva contraseña debe tener al menos 4 caracteres.',
            'nueva_contrasena.regex' => 'La nueva contraseña debe contener al menos una letra y un número.',
            'imagen.mimes' => 'La imagen debe ser un archivo de tipo: jpg, jpeg, png o gif.',
            'imagen.max' => 'La imagen no debe pesar más de 2MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if (!empty($request->nueva_contrasena)) {
            if (empty($request->contrasena_actual)) {
                return back()->withErrors(['contrasena_actual' => 'Debe ingresar su contraseña actual para cambiarla.'])->withInput();
            }
            
            if (!Hash::check($request->contrasena_actual, $admin->contrasena)) {
                return back()->withErrors(['contrasena_actual' => 'La contraseña actual es incorrecta.'])->withInput();
            }
        }

        $admin->nombres = $request->nombres;
        $admin->apellidos = $request->apellidos;
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'admin_'.$admin->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/administradores', $nombreImagen,'public');
            $admin->imagen = "/storage/".$ruta;
        }

        if (!empty($request->nueva_contrasena)) {
            $admin->contrasena = Hash::make($request->nueva_contrasena);
        }

        $admin->save();

        return redirect()->route('admin.perfil')->with('success', 'Perfil actualizado exitosamente');
    }

}
