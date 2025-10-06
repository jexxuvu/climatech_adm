<?php

namespace App\Http\Controllers;

use App\Models\Subtipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubtipoController extends Controller
{
    public function registros()
    {
        $subtipos = Subtipo::orderBy('created_at', 'desc')->paginate(15);
        return view("/subtipos/listar")->with("subtipos", $subtipos);
    }

    public function formulario()
    {
        return view("/subtipos/crear");
    }

    public function guardar(Request $request){
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:subtipos,nombre',
            'estado' => 'required|in:activo,inactivo',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nombre.required' => 'El nombre del subtipo es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'nombre.unique' => 'Este subtipo ya existe.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo o inactivo.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen.max' => 'La imagen no debe superar los 2MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $subtipo = new Subtipo();
        $subtipo->nombre = $request->nombre;
        $subtipo->imagen = '/storage/imagenes/subtipos/subtipo_default.png';
        $subtipo->estado = $request->estado ?? 'activo';
        $subtipo->save();

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'subtipo_'.$subtipo->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/subtipos', $nombreImagen,'public');
            $subtipo->imagen="/storage/".$ruta;
        }
       
        $subtipo->save();
        return redirect("/subtipos/listar")->with("status", 'Subtipo guardado exitosamente');
    }

    public function editar($id){
        $subtipo = Subtipo::find($id);
        return view("/subtipos/editar")->with("subtipo", $subtipo);
    }

    public function actualizar(Request $request, $id){
        $subtipo = Subtipo::find($id);
        
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:subtipos,nombre,'.$id,
            'estado' => 'required|in:activo,inactivo',
            'imagen' => 'nullable',
        ], [
            'nombre.required' => 'El nombre del subtipo es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'nombre.unique' => 'Este subtipo ya existe.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo o inactivo.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $subtipo->nombre = $request->nombre;
        $subtipo->estado = $request->estado;
        
        if ($request->hasFile('imagen')) {
            
            if ($subtipo->imagen && $subtipo->imagen !== '/storage/imagenes/subtipos/subtipo_default.png') {
                $rutaAnterior = public_path($subtipo->imagen);
                if (file_exists($rutaAnterior)) {
                    unlink($rutaAnterior);
                }
            }

            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'subtipo_'.$subtipo->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/subtipos', $nombreImagen,'public');
            $subtipo->imagen="/storage/".$ruta;
        }
        
        $subtipo->save();
        return redirect("/subtipos/listar")->with("success","Subtipo actualizado exitosamente");
    }

    public function mostrar($id)
    {
        $subtipo = Subtipo::find($id);
        return view('/subtipos/mostrar')->with('subtipo', $subtipo);
    }

    public function desactivarVista($id)
    {
        $subtipo = Subtipo::findOrFail($id);
        return view('subtipos.desactivar', compact('subtipo'));
    }

    public function desactivar($id)
    {
        $subtipo = Subtipo::find($id);
        $subtipo->estado = 'inactivo';
        $subtipo->save();
        return redirect('/subtipos/listar')->with('success', 'Subtipo desactivado exitosamente');
    }
} 