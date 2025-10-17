<?php
require_once '../config_simple.php';

// Verificar autenticacion de administrador
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

$success_message = '';
$error_message = '';

// Obtener configuraciones de modelos
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM modelo_configuracion ORDER BY modelo_barco");
    $stmt->execute();
    $configuraciones = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = 'Error al cargar configuraciones: ' . $e->getMessage();
    $configuraciones = [];
}

// Procesar actualizacion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_modelo'])) {
    $modelo_id = $_POST['modelo_id'];
    $caracteristicas = [
        'tiene_aguas_residuales' => isset($_POST['tiene_aguas_residuales']),
        'tiene_calefaccion' => isset($_POST['tiene_calefaccion']),
        'tiene_grupo_electrogeno' => isset($_POST['tiene_grupo_electrogeno']),
        'capacidad_combustible' => (int)$_POST['capacidad_combustible'],
        'capacidad_agua' => (int)$_POST['capacidad_agua'],
        'eslora' => sanitizeInput($_POST['eslora']),
        'manga' => sanitizeInput($_POST['manga']),
        'descripcion' => sanitizeInput($_POST['descripcion']),
        'secciones_activas' => $_POST['secciones_activas'] ?? []
    ];
    
    try {
        $stmt = $pdo->prepare("UPDATE modelo_configuracion SET caracteristicas = ? WHERE id = ?");
        $stmt->execute([json_encode($caracteristicas), $modelo_id]);
        $success_message = 'Configuracion actualizada exitosamente.';
        
        // Recargar configuraciones
        $stmt = $pdo->prepare("SELECT * FROM modelo_configuracion ORDER BY modelo_barco");
        $stmt->execute();
        $configuraciones = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error_message = 'Error al actualizar configuracion: ' . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Configuracion de Modelos - Panel Admin Klase A</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@300;400&display=swap');
        
        :root {
            --bg-dark: #000000;
            --text-primary: #FFFFFF;
            --text-secondary: #A0A0A0;
            --border-color: #333333;
            --accent-color: #FFFFFF;
            --font-display: 'Montserrat', sans-serif;
            --font-body: 'Roboto', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-dark);
            color: var(--text-primary);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .logo {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 700;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background-color: var(--accent-color);
            color: var(--bg-dark);
        }

        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .card {
            background-color: #111;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 400;
            color: var(--text-primary);
        }

        .form-input {
            background-color: #222;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            color: var(--text-primary);
            padding: 0.75rem;
            width: 100%;
            font-size: 1rem;
        }

        .form-input:focus {
            border-color: var(--accent-color);
            outline: none;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
        }

        .success-message {
            background-color: #059669;
            color: white;
            padding: 0.75rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .error-message {
            background-color: #dc2626;
            color: white;
            padding: 0.75rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .modelo-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .modelo-tab {
            padding: 1rem 2rem;
            background-color: #222;
            border: 1px solid var(--border-color);
            border-bottom: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modelo-tab.active {
            background-color: var(--accent-color);
            color: var(--bg-dark);
        }

        .modelo-content {
            display: none;
        }

        .modelo-content.active {
            display: block;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .secciones-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Configuracion de Modelos</div>
            <div>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>Volver al Admin
                </a>
            </div>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="success-message">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">
                <i class="fas fa-cogs mr-2"></i>Configuracion por Modelo de Barco
            </h2>
            <p style="color: var(--text-secondary); margin-bottom: 2rem;">
                Personalice las caracteristicas y secciones que apareceran en el panel de cada modelo de embarcacion.
            </p>

            <?php if (!empty($configuraciones)): ?>
            <div class="modelo-tabs">
                <?php foreach ($configuraciones as $index => $config): ?>
                    <?php $caracteristicas = json_decode($config['caracteristicas'], true); ?>
                    <div class="modelo-tab <?php echo $index === 0 ? 'active' : ''; ?>" 
                         onclick="showModelo(<?php echo $index; ?>)">
                        <?php echo htmlspecialchars($config['modelo_barco']); ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php foreach ($configuraciones as $index => $config): ?>
                <?php $caracteristicas = json_decode($config['caracteristicas'], true); ?>
                <div class="modelo-content <?php echo $index === 0 ? 'active' : ''; ?>" id="modelo-<?php echo $index; ?>">
                    <form method="POST" action="">
                        <input type="hidden" name="modelo_id" value="<?php echo $config['id']; ?>">
                        
                        <div class="grid-2">
                            <div>
                                <h3 style="margin-bottom: 1rem; color: var(--accent-color);">
                                    Caracteristicas Tecnicas
                                </h3>
                                
                                <div class="form-group">
                                    <label class="form-label">Eslora</label>
                                    <input type="text" name="eslora" class="form-input" 
                                           value="<?php echo htmlspecialchars($caracteristicas['eslora'] ?? ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Manga</label>
                                    <input type="text" name="manga" class="form-input" 
                                           value="<?php echo htmlspecialchars($caracteristicas['manga'] ?? ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Capacidad Combustible (Litros)</label>
                                    <input type="number" name="capacidad_combustible" class="form-input" 
                                           value="<?php echo $caracteristicas['capacidad_combustible'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Capacidad Agua (Litros)</label>
                                    <input type="number" name="capacidad_agua" class="form-input" 
                                           value="<?php echo $caracteristicas['capacidad_agua'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Descripcion del Modelo</label>
                                    <textarea name="descripcion" class="form-input" rows="3"><?php echo htmlspecialchars($caracteristicas['descripcion'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            
                            <div>
                                <h3 style="margin-bottom: 1rem; color: var(--accent-color);">
                                    Sistemas Disponibles
                                </h3>
                                
                                <div class="checkbox-group">
                                    <input type="checkbox" name="tiene_aguas_residuales" id="aguas_residuales_<?php echo $index; ?>"
                                           <?php echo ($caracteristicas['tiene_aguas_residuales'] ?? false) ? 'checked' : ''; ?>>
                                    <label for="aguas_residuales_<?php echo $index; ?>">Sistema de Aguas Residuales</label>
                                </div>
                                
                                <div class="checkbox-group">
                                    <input type="checkbox" name="tiene_calefaccion" id="calefaccion_<?php echo $index; ?>"
                                           <?php echo ($caracteristicas['tiene_calefaccion'] ?? false) ? 'checked' : ''; ?>>
                                    <label for="calefaccion_<?php echo $index; ?>">Sistema de Calefaccion</label>
                                </div>
                                
                                <div class="checkbox-group">
                                    <input type="checkbox" name="tiene_grupo_electrogeno" id="grupo_<?php echo $index; ?>"
                                           <?php echo ($caracteristicas['tiene_grupo_electrogeno'] ?? false) ? 'checked' : ''; ?>>
                                    <label for="grupo_<?php echo $index; ?>">Grupo Electrogeno</label>
                                </div>
                                
                                <h3 style="margin: 2rem 0 1rem 0; color: var(--accent-color);">
                                    Secciones Activas en el Panel
                                </h3>
                                
                                <div class="secciones-grid">
                                    <?php 
                                    $secciones_disponibles = [
                                        'bienvenida' => 'Bienvenida',
                                        'configuracion' => 'Configuracion',
                                        'resumen' => 'Resumen de Estado',
                                        'energia' => 'Sistema Electrico',
                                        'propulsion' => 'Propulsion',
                                        'sistemas' => 'Sistemas a Bordo',
                                        'seguridad' => 'Seguridad',
                                        'tutoriales' => 'Tutoriales'
                                    ];
                                    $secciones_activas = $caracteristicas['secciones_activas'] ?? [];
                                    ?>
                                    
                                    <?php foreach ($secciones_disponibles as $key => $nombre): ?>
                                        <div class="checkbox-group">
                                            <input type="checkbox" name="secciones_activas[]" 
                                                   value="<?php echo $key; ?>" 
                                                   id="seccion_<?php echo $key; ?>_<?php echo $index; ?>"
                                                   <?php echo in_array($key, $secciones_activas) ? 'checked' : ''; ?>>
                                            <label for="seccion_<?php echo $key; ?>_<?php echo $index; ?>"><?php echo $nombre; ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-top: 2rem; text-align: right;">
                            <button type="submit" name="actualizar_modelo" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Actualizar Configuracion
                            </button>
                        </div>
                    </form>
                </div>
            <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 2rem; color: var(--text-secondary);">
                    <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                    <p>No se encontraron configuraciones de modelos.</p>
                    <p>Ejecute el archivo database_modelos.sql en phpMyAdmin para crear las configuraciones por defecto.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showModelo(index) {
            // Ocultar todos los contenidos
            document.querySelectorAll('.modelo-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remover active de todas las tabs
            document.querySelectorAll('.modelo-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Mostrar el contenido seleccionado
            document.getElementById('modelo-' + index).classList.add('active');
            
            // Activar la tab seleccionada
            document.querySelectorAll('.modelo-tab')[index].classList.add('active');
        }
    </script>
</body>
</html>
