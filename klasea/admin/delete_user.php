<?php
require_once '../config_simple.php';

// Verificar autenticacion de administrador
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

$success_message = '';
$error_message = '';

// Obtener ID del usuario
$user_id = $_GET['id'] ?? null;
if (!$user_id) {
    header('Location: index.php');
    exit();
}

// Obtener datos del usuario antes de eliminar
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT nombre_completo, email FROM usuarios WHERE id = ?");
    $stmt->execute([$user_id]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        header('Location: index.php');
        exit();
    }
} catch (PDOException $e) {
    $error_message = 'Error al cargar usuario: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$user_id]);
        
        $success_message = 'Usuario eliminado exitosamente.';
        
        // Redirigir después de 2 segundos
        header("refresh:2;url=index.php");
    } catch (PDOException $e) {
        $error_message = 'Error al eliminar usuario: ' . $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Eliminar Usuario - Panel Admin Klase A</title>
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
            max-width: 600px;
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

        .btn-danger {
            background-color: #dc2626;
            color: white;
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
        }

        .warning-card {
            background-color: #dc2626;
            border: 1px solid #b91c1c;
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 2rem;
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

        .user-info {
            background-color: #1a1a1a;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 1rem;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Eliminar Usuario</div>
            <div>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>Volver
                </a>
            </div>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="success-message">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
                <br><small>Redirigiendo...</small>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($usuario && empty($success_message)): ?>
        <div class="warning-card">
            <h2 style="margin-bottom: 1rem; color: white;">
                <i class="fas fa-exclamation-triangle mr-2"></i>¡ADVERTENCIA!
            </h2>
            <p style="margin-bottom: 1rem;">
                Esta a punto de eliminar permanentemente el siguiente usuario:
            </p>
            
            <div class="user-info">
                <p><strong>Nombre:</strong> <?php echo htmlspecialchars($usuario['nombre_completo']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
            </div>
            
            <p style="color: #fecaca; font-weight: 700;">
                Esta accion NO se puede deshacer. Todos los datos del usuario seran eliminados permanentemente.
            </p>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">
                <i class="fas fa-trash mr-2"></i>Confirmar Eliminacion
            </h2>
            
            <form method="POST" action="">
                <p style="margin-bottom: 1.5rem;">
                    ¿Esta seguro de que desea eliminar este usuario? Esta accion es irreversible.
                </p>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" name="confirm_delete" class="btn btn-danger">
                        <i class="fas fa-trash mr-2"></i>Si, Eliminar Usuario
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Cancelar
                    </a>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>