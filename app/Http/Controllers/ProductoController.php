<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Marca;
use App\Models\Tipo;
use App\Models\Subtipo;
use App\Models\Presentacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    public function registros()
    {
       
        $productos = Producto::with(['marca', 'tipo', 'subtipo', 'presentacion'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
   
        $productosActivos = Producto::where('estado', 'activo')->count();
        $productosDescontinuados = Producto::where('estado', 'descontinuado')->count();
        $existenciaTotal = Producto::sum('existencia');
        
        
        $marcas = Marca::where('estado', 'activa')->get();
        $tipos = Tipo::where('estado', 'activo')->get();
        
        return view("/productos/listar")->with([
            "productos" => $productos,
            "productosActivos" => $productosActivos,
            "productosDescontinuados" => $productosDescontinuados,
            "existenciaTotal" => $existenciaTotal,
            "marcas" => $marcas,
            "tipos" => $tipos
        ]);
    }

    public function formulario()
    {
        $marcas = Marca::where('estado', 'activa')->get();
        $tipos = Tipo::where('estado', 'activo')->get();
        $subtipos = Subtipo::where('estado', 'activo')->get();
        $presentaciones = Presentacion::where('estado', 'activa')->get();

        return view("/productos/crear")->with([
            "marcas" => $marcas,
            "tipos" => $tipos,
            "subtipos" => $subtipos,
            "presentaciones" => $presentaciones
        ]);
    }

    public function guardar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|min:3',
            'descripcion' => 'required|string|max:1000',
            'marca_id' => 'required|exists:marcas,id',
            'tipo_id' => 'required|exists:tipos,id',
            'subtipo_id' => 'required|exists:subtipos,id',
            'presentacion_id' => 'required|exists:presentaciones,id',
            'precio' => 'required|numeric|min:0|max:999999.99',
            'existencia' => 'required|integer|min:0|max:999999',
            'descuento' => 'nullable|numeric|min:0|max:100',
            'estado' => 'required|in:activo,descontinuado',
            'modelo_3d' => 'nullable|string|max:255',
            'imagen_1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'imagen_2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'imagen_3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.max' => 'El nombre es muy largo, solo se admiten 255 caracteres.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.max' => 'La descripción no debe superar los 1000 caracteres.',
            'marca_id.required' => 'La marca es obligatoria.',
            'marca_id.exists' => 'La marca seleccionada no existe.',
            'tipo_id.required' => 'El tipo es obligatorio.',
            'tipo_id.exists' => 'El tipo seleccionado no existe.',
            'subtipo_id.required' => 'El subtipo es obligatorio.',
            'subtipo_id.exists' => 'El subtipo seleccionado no existe.',
            'presentacion_id.required' => 'La presentación es obligatoria.',
            'presentacion_id.exists' => 'La presentación seleccionada no existe.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.min' => 'El precio no puede ser negativo.',
            'precio.max' => 'El precio no puede superar $999,999.99.',
            'existencia.required' => 'La existencia es obligatoria.',
            'existencia.integer' => 'La existencia debe ser un número entero.',
            'existencia.min' => 'La existencia no puede ser negativa.',
            'existencia.max' => 'La existencia no puede superar 999,999 unidades.',
            'descuento.numeric' => 'El descuento debe ser un número.',
            'descuento.min' => 'El descuento no puede ser negativo.',
            'descuento.max' => 'El descuento no puede superar el 100%.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo o descontinuado.',
            'modelo_3d.max' => 'El modelo 3D no debe superar los 255 caracteres.',
            'imagen_1.image' => 'El archivo debe ser una imagen.',
            'imagen_1.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen_1.max' => 'La imagen no debe superar los 2MB.',
            'imagen_2.image' => 'El archivo debe ser una imagen.',
            'imagen_2.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen_2.max' => 'La imagen no debe superar los 2MB.',
            'imagen_3.image' => 'El archivo debe ser una imagen.',
            'imagen_3.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen_3.max' => 'La imagen no debe superar los 2MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        
        return \DB::transaction(function () use ($request) {
            $producto = new Producto();
            $producto->nombre = $request->nombre;
            $producto->descripcion = $request->descripcion;
            $producto->marca_id = $request->marca_id;
            $producto->tipo_id = $request->tipo_id;
            $producto->subtipo_id = $request->subtipo_id;
            $producto->presentacion_id = $request->presentacion_id;
            $producto->precio = $request->precio;
            $producto->existencia = $request->existencia;
            $producto->descuento = $request->descuento;
            $producto->estado = $request->estado;
            $producto->imagen_1 = '/storage/imagenes/productos/producto_default.png';
            $producto->imagen_2 = '/storage/imagenes/productos/producto_default.png';
            $producto->imagen_3 = '/storage/imagenes/productos/producto_default.png';
            $producto->modelo_3d = $request->modelo_3d;
            $producto->save();

      
            $this->procesarImagenes($request, $producto);

            return redirect("/productos/listar")->with("status", 'Producto guardado exitosamente');
        });
    }

    
    private function procesarImagenes(Request $request, Producto $producto)
    {
        $imagenes = ['imagen_1', 'imagen_2', 'imagen_3'];
        
        foreach ($imagenes as $index => $campo) {
            if ($request->hasFile($campo)) {
                $imagen = $request->file($campo);
                $extension = $imagen->getClientOriginalExtension();
                $nombreImagen = 'producto_' . $producto->id . '_' . ($index + 1) . '.' . $extension;
                
                
                $ruta = $imagen->storeAs('imagenes/productos', $nombreImagen, 'public');
                $producto->{$campo} = "/storage/" . $ruta;
                
               
                $this->copiarImagenACliente($nombreImagen);
            }
        }
        
        $producto->save();
    }

    
    private function copiarImagenACliente($nombreImagen)
    {
        $adminPath = public_path('storage/imagenes/productos/' . $nombreImagen);
        $clientePath = str_replace('pincel_magico', 'pincelCliente', $adminPath);
        $clienteDir = dirname($clientePath);
        
        
        if (!file_exists($clienteDir)) {
            mkdir($clienteDir, 0777, true);
        }
        
        
        if (file_exists($adminPath)) {
            copy($adminPath, $clientePath);
        }
    }

    public function editar($id)
    {
        $producto = Producto::find($id);
        $marcas = Marca::where('estado', 'activa')->get();
        $tipos = Tipo::where('estado', 'activo')->get();
        $subtipos = Subtipo::where('estado', 'activo')->get();
        $presentaciones = Presentacion::where('estado', 'activa')->get();

        return view("/productos/editar")->with([
            "producto" => $producto,
            "marcas" => $marcas,
            "tipos" => $tipos,
            "subtipos" => $subtipos,
            "presentaciones" => $presentaciones
        ]);
    }

    public function actualizar(Request $request, $id)
    {
        $producto = Producto::find($id);
        
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|min:3',
            'descripcion' => 'required|string|max:1000',
            'marca_id' => 'required|exists:marcas,id',
            'tipo_id' => 'required|exists:tipos,id',
            'subtipo_id' => 'required|exists:subtipos,id',
            'presentacion_id' => 'required|exists:presentaciones,id',
            'precio' => 'required|numeric|min:0|max:999999.99',
            'existencia' => 'required|integer|min:0|max:999999',
            'descuento' => 'nullable|numeric|min:0|max:100',
            'estado' => 'required|in:activo,descontinuado',
            'modelo_3d' => 'nullable|string|max:255',
            'imagen_1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'imagen_2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'imagen_3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.max' => 'El nombre es muy largo, solo se admiten 255 caracteres.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.max' => 'La descripción no debe superar los 1000 caracteres.',
            'marca_id.required' => 'La marca es obligatoria.',
            'marca_id.exists' => 'La marca seleccionada no existe.',
            'tipo_id.required' => 'El tipo es obligatorio.',
            'tipo_id.exists' => 'El tipo seleccionado no existe.',
            'subtipo_id.required' => 'El subtipo es obligatorio.',
            'subtipo_id.exists' => 'El subtipo seleccionado no existe.',
            'presentacion_id.required' => 'La presentación es obligatoria.',
            'presentacion_id.exists' => 'La presentación seleccionada no existe.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.min' => 'El precio no puede ser negativo.',
            'precio.max' => 'El precio no puede superar $999,999.99.',
            'existencia.required' => 'La existencia es obligatoria.',
            'existencia.integer' => 'La existencia debe ser un número entero.',
            'existencia.min' => 'La existencia no puede ser negativa.',
            'existencia.max' => 'La existencia no puede superar 999,999 unidades.',
            'descuento.numeric' => 'El descuento debe ser un número.',
            'descuento.min' => 'El descuento no puede ser negativo.',
            'descuento.max' => 'El descuento no puede superar el 100%.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo o descontinuado.',
          
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        
        return \DB::transaction(function () use ($request, $producto) {
            $producto->nombre = $request->nombre;
            $producto->descripcion = $request->descripcion;
            $producto->marca_id = $request->marca_id;
            $producto->tipo_id = $request->tipo_id;
            $producto->subtipo_id = $request->subtipo_id;
            $producto->presentacion_id = $request->presentacion_id;
            $producto->precio = $request->precio;
            $producto->existencia = $request->existencia;
            $producto->descuento = $request->descuento;
            $producto->estado = $request->estado;
            $producto->modelo_3d = $request->modelo_3d;

            
            $this->procesarImagenes($request, $producto);

            return redirect("/productos/listar")->with("success", "Producto actualizado exitosamente");
        });
    }

    public function mostrar($id)
    {
        $producto = Producto::find($id);
        return view('/productos/mostrar')->with('producto', $producto);
    }

    public function desactivarVista($id)
    {
        $producto = Producto::with(['marca', 'tipo', 'subtipo', 'presentacion'])->findOrFail($id);
        return view('productos.desactivar', compact('producto'));
    }

    public function desactivar($id)
    {
        $producto = Producto::find($id);
        $producto->estado = 'descontinuado';
        $producto->save();
        return redirect('/productos/listar')->with('success', 'Producto descontinuado exitosamente');
    }
}
