<?php
require_once '../config_simple.php';

// Verificar autenticacion de administrador
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

$success_message = '';
$error_message = '';
$usuario = null;

// Obtener ID del usuario
$user_id = $_GET['id'] ?? null;
if (!$user_id) {
    header('Location: index.php');
    exit();
}

// Obtener datos del usuario
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, nombre_completo, email, modelo_barco, imagen_unidad FROM usuarios WHERE id = ?");
    $stmt->execute([$user_id]);
    $usuario = $stmt->fetch();
    
    if (!$usuario) {
        header('Location: index.php');
        exit();
    }
} catch (PDOException $e) {
    $error_message = 'Error al cargar usuario: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = sanitizeInput($_POST['nombre_completo'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $modelo_barco = sanitizeInput($_POST['modelo_barco'] ?? '');
    $imagen_unidad = sanitizeInput($_POST['imagen_unidad'] ?? '');
    
    if (empty($nombre) || empty($email) || empty($modelo_barco)) {
        $error_message = 'Por favor, complete todos los campos obligatorios.';
    } else {
        try {
            // Verificar si el email ya existe en otro usuario
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $error_message = 'El email ya esta registrado por otro usuario.';
            } else {
                // Actualizar usuario
                if (!empty($password)) {
                    $hashedPassword = hashPassword($password);
                    $stmt = $pdo->prepare("UPDATE usuarios SET nombre_completo = ?, email = ?, password = ?, modelo_barco = ?, imagen_unidad = ? WHERE id = ?");
                    $stmt->execute([$nombre, $email, $hashedPassword, $modelo_barco, $imagen_unidad, $user_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE usuarios SET nombre_completo = ?, email = ?, modelo_barco = ?, imagen_unidad = ? WHERE id = ?");
                    $stmt->execute([$nombre, $email, $modelo_barco, $imagen_unidad, $user_id]);
                }
                
                $success_message = 'Usuario actualizado exitosamente.';
                
                // Actualizar datos del usuario para mostrar
                $usuario['nombre_completo'] = $nombre;
                $usuario['email'] = $email;
                $usuario['modelo_barco'] = $modelo_barco;
                $usuario['imagen_unidad'] = $imagen_unidad;
            }
        } catch (PDOException $e) {
            $error_message = 'Error al actualizar usuario: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Editar Usuario - Panel Admin Klase A</title>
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
            max-width: 800px;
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

        .form-select {
            background-color: #222;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            color: var(--text-primary);
            padding: 0.75rem;
            width: 100%;
            font-size: 1rem;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Editar Usuario</div>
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
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($usuario): ?>
        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">
                <i class="fas fa-user-edit mr-2"></i>Editar Usuario #<?php echo htmlspecialchars($usuario['id']); ?>
            </h2>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nombre_completo" class="form-label">
                        <i class="fas fa-user mr-2"></i>Nombre Completo *
                    </label>
                    <input 
                        type="text" 
                        id="nombre_completo" 
                        name="nombre_completo" 
                        class="form-input" 
                        value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope mr-2"></i>Email *
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        value="<?php echo htmlspecialchars($usuario['email']); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock mr-2"></i>Nueva Contraseña
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input"
                        placeholder="Dejar vacio para mantener la contraseña actual"
                    >
                </div>

                <div class="form-group">
                    <label for="modelo_barco" class="form-label">
                        <i class="fas fa-ship mr-2"></i>Modelo de Barco *
                    </label>
                    <select id="modelo_barco" name="modelo_barco" class="form-select" required>
                        <option value="">Seleccione un modelo</option>
                        <option value="K34" <?php echo $usuario['modelo_barco'] === 'K34' ? 'selected' : ''; ?>>K34</option>
                        <option value="K37" <?php echo $usuario['modelo_barco'] === 'K37' ? 'selected' : ''; ?>>K37</option>
                        <option value="K42" <?php echo $usuario['modelo_barco'] === 'K42' ? 'selected' : ''; ?>>K42</option>
                        <option value="K43" <?php echo $usuario['modelo_barco'] === 'K43' ? 'selected' : ''; ?>>K43</option>
                        <option value="K52" <?php echo $usuario['modelo_barco'] === 'K52' ? 'selected' : ''; ?>>K52</option>
                        <option value="K64" <?php echo $usuario['modelo_barco'] === 'K64' ? 'selected' : ''; ?>>K64</option>
                        <option value="K77" <?php echo $usuario['modelo_barco'] === 'K77' ? 'selected' : ''; ?>>K77</option>
                        <option value="K85" <?php echo $usuario['modelo_barco'] === 'K85' ? 'selected' : ''; ?>>K85</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="imagen_unidad" class="form-label">
                        <i class="fas fa-image mr-2"></i>Imagen de la Unidad
                    </label>
                    <input 
                        type="text" 
                        id="imagen_unidad" 
                        name="imagen_unidad" 
                        class="form-input" 
                        value="<?php echo htmlspecialchars($usuario['imagen_unidad']); ?>"
                        placeholder="assets/img/k42.jpg"
                    >
                    <small style="color: var(--text-secondary); font-size: 0.875rem;">
                        Ruta relativa a la imagen del barco (opcional)
                    </small>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Actualizar Usuario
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