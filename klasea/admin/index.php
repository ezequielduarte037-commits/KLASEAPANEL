<?php
require_once '../config_simple.php';

// Verificar autenticacion basica (en produccion usar un sistema mas robusto)
$admin_password = 'admin123'; // Cambiar en produccion
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if (!$is_admin) {
    if (isset($_POST['admin_password']) && $_POST['admin_password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $is_admin = true;
    } else {
        $login_error = isset($_POST['admin_password']) ? 'Contraseña incorrecta' : '';
    }
}

if (!$is_admin) {
    ?>
    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Panel de Administracion - Klase A</title>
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
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .login-container {
                background-color: #111;
                border: 1px solid var(--border-color);
                border-radius: 8px;
                padding: 3rem;
                width: 100%;
                max-width: 400px;
            }

            .logo {
                font-family: var(--font-display);
                font-size: 3rem;
                font-weight: 700;
                text-align: center;
                margin-bottom: 0.5rem;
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

            .btn-login {
                background-color: var(--accent-color);
                color: var(--bg-dark);
                font-weight: 700;
                border-radius: 4px;
                padding: 0.75rem 1.5rem;
                width: 100%;
                font-size: 1rem;
                cursor: pointer;
                border: none;
            }

            .error-message {
                background-color: #dc2626;
                color: white;
                padding: 0.75rem;
                border-radius: 4px;
                margin-bottom: 1rem;
                font-size: 0.875rem;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="logo-container" style="text-align: center; margin-bottom: 1rem;">
                <img src="../assets/img/logo-klasea.png" alt="Klase A Logo" style="max-width: 200px; height: auto; display: block; margin: 0 auto;">
            </div>
            <h2 style="text-align: center; margin-bottom: 2rem;">Panel de Administracion</h2>
            
            <?php if (!empty($login_error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <?php echo htmlspecialchars($login_error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="admin_password" class="form-label">
                        <i class="fas fa-lock mr-2"></i>Contraseña de Administrador
                    </label>
                    <input 
                        type="password" 
                        id="admin_password" 
                        name="admin_password" 
                        class="form-input" 
                        placeholder="••••••••"
                        required
                    >
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Acceder
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 1rem;">
                <a href="../login.php" style="color: var(--text-secondary); text-decoration: none;">
                    <i class="fas fa-arrow-left mr-2"></i>Volver al Login Principal
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Procesar logout
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    header('Location: index.php');
    exit();
}

// Obtener usuarios
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, nombre_completo, email, modelo_barco, imagen_unidad FROM usuarios ORDER BY id DESC");
    $stmt->execute();
    $usuarios = $stmt->fetchAll();
} catch (PDOException $e) {
    $usuarios = [];
    $error = "Error al cargar usuarios: " . $e->getMessage();
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Panel de Administracion - Klase A</title>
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

        .table {
            width: 100%;
            border-collapse: collapse;
            background-color: #111;
            border-radius: 8px;
            overflow: hidden;
        }

        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .table th {
            background-color: #222;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.875rem;
        }

        .table tr:hover {
            background-color: #1a1a1a;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
        }

        .card {
            background-color: #111;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: #111;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--accent-color);
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.875rem;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo" style="display: flex; align-items: center; gap: 1rem;">
                <img src="../assets/img/logo-klasea.png" alt="Klase A Logo" style="max-width: 120px; height: auto;">
                <span>Admin</span>
            </div>
            <div>
                <a href="config_modelos.php" class="btn btn-primary" style="background-color: #059669; margin-right: 0.5rem;">
                    <i class="fas fa-cogs mr-2"></i>Configurar Modelos
                </a>
                <a href="create_user.php" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>Nuevo Usuario
                </a>
                <a href="?logout=1" class="btn btn-secondary">
                    <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesion
                </a>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="card" style="background-color: #dc2626; color: white;">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($usuarios); ?></div>
                <div class="stat-label">Total Usuarios</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($usuarios, fn($u) => $u['modelo_barco'] === 'K42')); ?></div>
                <div class="stat-label">Usuarios K42</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($usuarios, fn($u) => $u['modelo_barco'] === 'K77')); ?></div>
                <div class="stat-label">Usuarios K77</div>
            </div>
        </div>

        <div class="card">
            <h2 style="margin-bottom: 1rem;">
                <i class="fas fa-users mr-2"></i>Gestion de Usuarios
            </h2>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Modelo</th>
                        <th>Imagen</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['nombre_completo']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                            <td>
                                <span style="background-color: #333; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($usuario['modelo_barco']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($usuario['imagen_unidad']): ?>
                                    <img src="../<?php echo htmlspecialchars($usuario['imagen_unidad']); ?>" 
                                         alt="<?php echo htmlspecialchars($usuario['modelo_barco']); ?>" 
                                         style="width: 40px; height: 20px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <span style="color: var(--text-secondary);">Sin imagen</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="edit_user.php?id=<?php echo $usuario['id']; ?>" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete_user.php?id=<?php echo $usuario['id']; ?>" 
                                       class="btn btn-danger" 
                                       style="padding: 0.25rem 0.5rem; font-size: 0.875rem;"
                                       onclick="return confirm('¿Esta seguro de que desea eliminar este usuario?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>