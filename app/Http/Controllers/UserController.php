<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function registros()
    {
        $usuarios = User::orderBy('created_at', 'desc')->paginate(20);
        return view("/users/listar")->with("users", $usuarios);
    }

    public function formulario()
    {
        $usuarios = User::all();
        $clientesActivos = User::where('estado', 'activo')->count();
        $clientesBaja = User::where('estado', 'baja')->count();
        
        return view("/users/crear")->with([
            "users" => $usuarios,
            "clientesActivos" => $clientesActivos,
            "clientesBaja" => $clientesBaja
        ]);
    }

    public function guardar(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'telefono' => ['required','string','size:10','regex:/^[0-9]{10}$/'],
            'pais' => 'required|string|max:255',
            'estado_dir' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'calle' => 'required|string|max:255',
            'numero_exterior' => 'required|string|max:50',
            'localidad' => 'required|string|max:255',
            'ccp' => 'required|string|max:10',
            'email' => ['required','string','email','max:255','unique:users','regex:/^.+@.+\..+$/'],
            'password' => [
                'required',
                'string',
                'min:4',
                'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'
            ],
            'estado' => 'required|in:activo,baja',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
            'apellido_materno.required' => 'El apellido materno es obligatorio.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.size' => 'El teléfono debe tener exactamente 10 dígitos.',
            'telefono.regex' => 'El teléfono debe contener solo números y tener 10 dígitos.',
            'pais.required' => 'El país es obligatorio.',
            'estado_dir.required' => 'El estado/provincia es obligatorio.',
            'ciudad.required' => 'La ciudad es obligatoria.',
            'calle.required' => 'La calle es obligatoria.',
            'numero_exterior.required' => 'El número exterior es obligatorio.',
            'localidad.required' => 'La localidad es obligatoria.',
            'ccp.required' => 'El código postal es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe tener un formato válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'email.regex' => 'El correo electrónico debe contener "@" y ".".',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 4 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una letra y un número.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo o baja.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen.max' => 'La imagen no debe superar los 2MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = new User();
        $user->name = $request->name;
        $user->apellido_paterno = $request->apellido_paterno;
        $user->apellido_materno = $request->apellido_materno;
        $user->telefono = $request->telefono;
        $user->calle = $request->calle;
        $user->numero_exterior = $request->numero_exterior;
        $user->pais = $request->pais;
        $user->estado_dir = $request->estado_dir;
        $user->ciudad = $request->ciudad;
        $user->localidad = $request->localidad;
        $user->ccp = $request->ccp;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->estado = $request->estado;
        
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $filename = 'imagen_' . time() . '.' . $file->getClientOriginalExtension();
            
           
            $adminPath = public_path('storage/imagenes/users/');
            if (!file_exists($adminPath)) {
                mkdir($adminPath, 0777, true);
            }
            $file->move($adminPath, $filename);
            
            
            $clientePath = str_replace('pincel_magico', 'pincelCliente', $adminPath);
            if (!file_exists($clientePath)) {
                mkdir($clientePath, 0777, true);
            }
            
           
            if (file_exists($adminPath . $filename)) {
                copy($adminPath . $filename, $clientePath . $filename);
            }
            
            $user->imagen = 'storage/imagenes/users/' . $filename;
        } else {
            $user->imagen = 'storage/imagenes/users/user_default.png';
        }
        
        $user->save();
        return redirect("/users/listar")->with("status", 'Usuario guardado exitosamente');
    }

    public function editar($id){
        $user = User::find($id);
        return view("/users/editar")->with("user",$user);
    }

    public function actualizar(Request $request, $id){
        $user = User::find($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'telefono' => ['required','string','size:10','regex:/^[0-9]{10}$/'],
            'pais' => 'required|string|max:255',
            'estado_dir' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'calle' => 'required|string|max:255',
            'numero_exterior' => 'required|string|max:50',
            'localidad' => 'required|string|max:255',
            'ccp' => 'required|string|max:10',
            'email' => ['required','string','email','max:255','unique:users,email,'.$id,'regex:/^.+@.+\..+$/'],
            'password' => [
                'nullable',
                'string',
                'min:4',
                'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'
            ],
            'estado' => 'required|in:activo,baja',
            'imagen' => 'nullable',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
            'apellido_materno.required' => 'El apellido materno es obligatorio.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.size' => 'El teléfono debe tener exactamente 10 dígitos.',
            'telefono.regex' => 'El teléfono debe contener solo números y tener 10 dígitos.',
            'pais.required' => 'El país es obligatorio.',
            'estado_dir.required' => 'El estado/provincia es obligatorio.',
            'ciudad.required' => 'La ciudad es obligatoria.',
            'calle.required' => 'La calle es obligatoria.',
            'numero_exterior.required' => 'El número exterior es obligatorio.',
            'localidad.required' => 'La localidad es obligatoria.',
            'ccp.required' => 'El código postal es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe tener un formato válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'email.regex' => 'El correo electrónico debe contener "@" y ".".',
            'password.min' => 'La contraseña debe tener al menos 4 caracteres.',
            'password.regex' => 'La contraseña debe contener al menos una letra y un número.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser activo o baja.',
            
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user->name = $request->name;
        $user->apellido_paterno = $request->apellido_paterno;
        $user->apellido_materno = $request->apellido_materno;
        $user->telefono = $request->telefono;
        $user->calle = $request->calle;
        $user->numero_exterior = $request->numero_exterior;
        $user->pais = $request->pais;
        $user->estado_dir = $request->estado_dir;
        $user->ciudad = $request->ciudad;
        $user->localidad = $request->localidad;
        $user->ccp = $request->ccp;
        $user->email = $request->email;
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }
        $user->estado = $request->estado;
        
        if ($request->hasFile('imagen')) {
         
            if ($user->imagen && $user->imagen !== 'storage/imagenes/users/user_default.png') {
                $adminPath = public_path($user->imagen);
                $clientePath = str_replace('pincel_magico', 'pincelCliente', $adminPath);
                if (file_exists($adminPath)) {
                    @unlink($adminPath);
                }
                if (file_exists($clientePath)) {
                    @unlink($clientePath);
                }
            }

            $file = $request->file('imagen');
            $filename = 'imagen_' . $user->id . '.' . $file->getClientOriginalExtension();
            
          
            $adminPath = public_path('storage/imagenes/users/');
            if (!file_exists($adminPath)) {
                mkdir($adminPath, 0777, true);
            }
            $file->move($adminPath, $filename);
            
         
            $clientePath = str_replace('pincel_magico', 'pincelCliente', $adminPath);
            if (!file_exists($clientePath)) {
                mkdir($clientePath, 0777, true);
            }
            
          
            if (file_exists($adminPath . $filename)) {
                copy($adminPath . $filename, $clientePath . $filename);
            }
            
            $user->imagen = 'storage/imagenes/users/' . $filename;
        }
        
        $user->save();
        return redirect("/users/listar")->with("success","Usuario actualizado exitosamente");
    }

    public function mostrar($id)
    {
        $user = User::find($id);
        return view('/users/mostrar')->with('user', $user);
    }

    public function desactivarVista($id)
    {
        $user = User::findOrFail($id);
        return view('users.desactivar', compact('user'));
    }

    public function desactivar($id)
    {
        $user = User::find($id);
        $user->estado = 'baja';
        $user->save();
        return redirect('/users/listar')->with('success', 'Usuario desactivado exitosamente');
    }
} 