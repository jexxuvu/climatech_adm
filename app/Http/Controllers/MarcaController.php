<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MarcaController extends Controller
{
    public function registros()
    {
        $marcas = Marca::orderBy('created_at', 'desc')->paginate(15);
        
        // Contar marcas por estado
        $marcasActivas = Marca::where('estado', 'activa')->count();
        $marcasInactivas = Marca::where('estado', 'inactiva')->count();
        
        return view("/marcas/listar")->with([
            "marcas" => $marcas,
            "marcasActivas" => $marcasActivas,
            "marcasInactivas" => $marcasInactivas
        ]);
    }

    public function formulario()
    {
        $marcas = Marca::all();
        return view("/marcas/crear")->with("marcas", $marcas);
    }

    public function guardar(Request $request){
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:marcas',
            'estado' => 'required|in:activa,inactiva',
            'imagen' => 'nullable',
        ], [
            'nombre.required' => 'El nombre de la marca es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'nombre.unique' => 'Esta marca ya existe.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activa o inactiva.',
            
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $marca = new Marca();
        $marca->nombre = $request->nombre;
        $marca->imagen = '/storage/imagenes/marcas/marca_default.png';
        $marca->estado = $request->estado;
        $marca->save();

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'marca_'.$marca->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/marcas', $nombreImagen,'public');
            $marca->imagen="/storage/".$ruta;
        }

        $marca->save();
        return redirect("/marcas/listar")->with("status", 'Marca guardada exitosamente');
    }

    public function editar($id){
        $marca = Marca::find($id);
        return view("/marcas/editar")->with("marca",$marca);
    }

    public function actualizar(Request $request, $id){
        $marca = Marca::find($id);
        
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:marcas,nombre,'.$id,
            'estado' => 'required|in:activa,inactiva',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nombre.required' => 'El nombre de la marca es obligatorio.',
            'nombre.max' => 'El nombre no debe superar los 255 caracteres.',
            'nombre.unique' => 'Esta marca ya existe.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activa o inactiva.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen.max' => 'La imagen no debe superar los 2MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $marca->nombre = $request->nombre;
        $marca->estado = $request->estado;

        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $extension = $imagen->getClientOriginalExtension();
            $nombreImagen = 'marca_'.$marca->id.'.'.$extension;
            $ruta = $imagen->storeAs('imagenes/marcas', $nombreImagen,'public');
            $marca->imagen="/storage/".$ruta;
        }
       
        $marca->save();

        return redirect("/marcas/listar")->with("success","Marca actualizada exitosamente");
    }

    public function mostrar($id)
    {
        $marca = Marca::find($id);
        return view('/marcas/mostrar')->with('marca', $marca);
    }

    public function desactivarVista($id)
    {
        $marca = Marca::findOrFail($id);
        return view('marcas.desactivar', compact('marca'));
    }

    public function desactivar($id)
    {
        $marca = Marca::find($id);
        $marca->estado = 'inactiva';
        $marca->save();
        return redirect('/marcas/listar')->with('success', 'Marca desactivada exitosamente');
    }
} 