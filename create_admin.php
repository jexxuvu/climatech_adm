<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

try {
    // Crear el admin
    $admin = new Admin();
    $admin->usuario = 'admin1';
    $admin->contrasena = Hash::make('jasmina7538');
    $admin->nombres = 'Administrador';
    $admin->apellidos = 'Sistema';
    $admin->imagen = 'default.jpg';
    $admin->rol = 'maestro';
    $admin->estado = 'activo';
    $admin->save();
    
    echo "✅ Admin1 creado exitosamente!\n";
    echo "ID: " . $admin->id . "\n";
    echo "Usuario: admin1\n";
    echo "Contraseña: jasmina7538\n";
    echo "Nombres: Administrador\n";
    echo "Apellidos: Sistema\n";
    echo "Rol: maestro\n";
    echo "Estado: activo\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

// Eliminar el archivo temporal
unlink(__FILE__); 