<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function in(Request $req){
        $req->validate([
            'usuario' => 'required',
            'contrasena' => 'required'
        ]);

        $admin = Admin::where('usuario', $req->usuario)->first();
        
        if (!$admin){   
            return redirect()->back()->withErrors(['usuario' => 'Usuario incorrecto']);
        }

        if($admin->estado != 'activo'){
            return redirect()->back()->withErrors(['cuenta' => 'Cuenta suspendida o dada de baja, consulte con el administrador']);
        }

        if(!Hash::check($req->contrasena, $admin->contrasena)){
            return redirect()->back()->withErrors(['contrasena' => 'Contraseña incorrecta']);
        }
        Auth::guard('admin')->login($admin);
        
        return redirect()->route('admin.dashboard');
    }

    public function out(Request $req){
        Auth::guard('admin')->logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect()->route('inicio');
    }
}
