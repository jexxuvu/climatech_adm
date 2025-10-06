<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TipoController extends Controller
{
    public function registros()
    {
        $tipos = Tipo::orderBy('created_at', 'desc')->paginate(15);
        return view("/tipos/listar")->with("tipos", $tipos);
    }

    public function formulario()
    {
        $tipos = Tipo::all();
        return view("/tipos/crear")->with("tipos", $tipos);
    }

    public function guardar(Request $request){
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:tipos',
            'estado' => 'required|in:activo,inactivo',
            'imagen' => 'nullable',
        ], [
            'nombre.required' => 'El nombre del tipo es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'nombre.unique' => 'Este tipo ya existe.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo o inactivo.',
           
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tipo = new Tipo();
        $tipo->nombre = $request->nombre;
        $tipo->imagen = '/storage/imagenes/tipos/tipo_default.png';
        $tipo->estado = $request->estado ?? 'activo';
        $tipo->save();

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'tipo_'.$tipo->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/tipos', $nombreImagen,'public');
            $tipo->imagen="/storage/".$ruta;
        }
    
        $tipo->save();
        return redirect("/tipos/listar")->with("status", 'Tipo guardado exitosamente');
    }

    public function editar($id){
        $tipo = Tipo::find($id);
        return view("/tipos/editar")->with("tipo",$tipo);
    }

    public function actualizar(Request $request, $id){
        $tipo = Tipo::find($id);
        
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:tipos,nombre,'.$id,
            'estado' => 'required|in:activo,inactivo',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nombre.required' => 'El nombre del tipo es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'nombre.unique' => 'Este tipo ya existe.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo o inactivo.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen.max' => 'La imagen no debe superar los 2MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tipo->nombre = $request->nombre;
        $tipo->estado = $request->estado;

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'tipo_'.$tipo->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/tipos', $nombreImagen,'public');
            $tipo->imagen="/storage/".$ruta;
        }
        
        $tipo->save();

        return redirect("/tipos/listar")->with("success","Tipo actualizado exitosamente");
    }

    public function mostrar($id)
    {
        $tipo = Tipo::find($id);
        return view('/tipos/mostrar')->with('tipo', $tipo);
    }

    public function desactivarVista($id)
    {
        $tipo = Tipo::findOrFail($id);
        return view('tipos.desactivar', compact('tipo'));
    }

    public function desactivar($id)
    {
        $tipo = Tipo::find($id);
        $tipo->estado = 'inactivo';
        $tipo->save();
        return redirect('/tipos/listar')->with('success', 'Tipo desactivado exitosamente');
    }
} 