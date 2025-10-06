<?php

namespace App\Http\Controllers;

use App\Models\Presentacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PresentacionController extends Controller
{
    public function registros()
    {
        $presentaciones = Presentacion::all();
        return view("/presentaciones/listar")->with("presentaciones", $presentaciones);
    }

    public function formulario()
    {
        return view("/presentaciones/crear");
    }

    public function guardar(Request $request){
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:presentaciones',
            'estado' => 'required|in:activa,inactiva',
            'imagen' => 'nullable',
        ], [
            'nombre.required' => 'El nombre de la presentación es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'nombre.unique' => 'Esta presentación ya existe.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activa o inactiva.',

        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $presentacion = new Presentacion();
        $presentacion->nombre = $request->nombre;
        $presentacion->imagen = '/storage/imagenes/presentaciones/presentacion_default.png';
        $presentacion->estado = $request->estado ?? 'activa';
        $presentacion->save();

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'presentacion_'.$presentacion->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/presentaciones', $nombreImagen,'public');
            $presentacion->imagen="/storage/".$ruta;
        }
       
        $presentacion->save();
        return redirect("/presentaciones/listar")->with("status", 'Presentación guardada exitosamente');
    }

    public function editar($id){
        $presentacion = Presentacion::find($id);
        return view("/presentaciones/editar")->with(["presentacion" => $presentacion]);
    }

    public function actualizar(Request $request, $id){
        $presentacion = Presentacion::find($id);
        
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:presentaciones,nombre,'.$id,
            'estado' => 'required|in:activa,inactiva',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nombre.required' => 'El nombre de la presentación es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'nombre.unique' => 'Esta presentación ya existe.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activa o inactiva.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen.max' => 'La imagen no debe superar los 2MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $presentacion->nombre = $request->nombre;
        $presentacion->estado = $request->estado;

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'presentacion_'.$presentacion->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/presentaciones', $nombreImagen,'public');
            $presentacion->imagen="/storage/".$ruta;
        }
       
        $presentacion->save();

        return redirect("/presentaciones/listar")->with("success","Presentación actualizada exitosamente");
    }

    public function mostrar($id)
    {
        $presentacion = Presentacion::find($id);
        return view('/presentaciones/mostrar')->with('presentacion', $presentacion);
    }

    public function desactivarVista($id)
    {
        $presentacion = Presentacion::findOrFail($id);
        return view('presentaciones.desactivar', compact('presentacion'));
    }

    public function desactivar($id)
    {
        $presentacion = Presentacion::find($id);
        $presentacion->estado = 'inactiva';
        $presentacion->save();
        return redirect('/presentaciones/listar')->with('success', 'Presentación desactivada exitosamente');
    }
} 