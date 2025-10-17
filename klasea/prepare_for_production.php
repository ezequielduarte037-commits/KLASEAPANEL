<?php
/**
 * Script para preparar el proyecto para producción
 * Cambia automáticamente config_simple.php por config_production.php
 */

echo "🚀 Preparando Panel Operativo Klase A para producción...\n\n";

// Archivos a modificar
$files_to_update = [
    'login.php',
    'logout.php', 
    'panel.php',
    'admin/index.php',
    'admin/create_user.php',
    'admin/edit_user.php',
    'admin/delete_user.php'
];

$updated_files = 0;
$errors = [];

foreach ($files_to_update as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Cambiar require_once 'config_simple.php' por config_production.php
        $new_content = str_replace(
            "require_once 'config_simple.php';",
            "require_once 'config_production.php';",
            $content
        );
        
        if ($content !== $new_content) {
            if (file_put_contents($file, $new_content)) {
                echo "✅ Actualizado: $file\n";
                $updated_files++;
            } else {
                $errors[] = "❌ Error al actualizar: $file";
            }
        } else {
            echo "ℹ️  No necesita cambios: $file\n";
        }
    } else {
        $errors[] = "❌ Archivo no encontrado: $file";
    }
}

echo "\n📊 Resumen:\n";
echo "Archivos actualizados: $updated_files\n";
echo "Errores: " . count($errors) . "\n";

if (!empty($errors)) {
    echo "\n❌ Errores encontrados:\n";
    foreach ($errors as $error) {
        echo "$error\n";
    }
}

echo "\n🎯 Próximos pasos:\n";
echo "1. Editar config_production.php con datos reales de tu hosting\n";
echo "2. Subir todos los archivos a tu hosting\n";
echo "3. Crear base de datos y importar archivos SQL\n";
echo "4. Probar el panel en producción\n\n";

echo "¡Listo para desplegar! 🚀\n";
?>
