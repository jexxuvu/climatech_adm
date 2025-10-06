<?php

// Configuración de la base de datos
$host = 'localhost';
$dbname = 'pincel_magico';
$username = 'root';
$password = ''; // Cambia esto si tienes contraseña

try {
    // Crear conexión PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conectado a la base de datos exitosamente\n";
    
    // Comando SQL para agregar el estado 'rembolso'
    $sql = "ALTER TABLE pedidos MODIFY COLUMN estado ENUM('pendiente', 'pagado', 'enviado', 'entregado', 'cancelado', 'rembolso') NOT NULL DEFAULT 'pendiente'";
    
    // Ejecutar el comando
    $pdo->exec($sql);
    
    echo "✅ Estado 'rembolso' agregado exitosamente a la tabla pedidos\n";
    
    // Verificar que se aplicó correctamente
    $stmt = $pdo->query("DESCRIBE pedidos");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $column) {
        if ($column['Field'] === 'estado') {
            echo "✅ Columna estado actualizada: " . $column['Type'] . "\n";
            break;
        }
    }
    
    echo "\n🎉 ¡Proceso completado exitosamente!\n";
    echo "Ahora puedes usar el estado 'rembolso' en tu aplicación.\n";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

// Eliminar el archivo temporal
unlink(__FILE__);
echo "\n🗑️ Archivo temporal eliminado.\n";
?> 