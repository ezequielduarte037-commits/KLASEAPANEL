<?php
require_once 'config_simple.php';

// Si el usuario ya esta autenticado, redirigir al panel
if (isUserAuthenticated()) {
    header('Location: panel.php');
    exit();
}

$error_message = '';

// Procesar el formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error_message = 'Por favor, complete todos los campos.';
    } else {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("SELECT id, nombre_completo, email, password, modelo_barco, imagen_unidad FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && verifyPassword($password, $user['password'])) {
                // Login exitoso
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nombre_completo'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_model'] = $user['modelo_barco'];
                $_SESSION['user_image_url'] = $user['imagen_unidad'];
                
                header('Location: panel.php');
                exit();
            } else {
                $error_message = 'Credenciales incorrectas. Verifique su email y contraseña.';
            }
        } catch (PDOException $e) {
            error_log("Error en login: " . $e->getMessage());
            $error_message = 'Error del sistema. Por favor, intente mas tarde.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Klase A — Acceso al Panel Operativo</title>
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
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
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
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .logo {
      font-family: var(--font-display);
      font-size: 3rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 0.5rem;
    }

    .subtitle {
      text-align: center;
      color: var(--text-secondary);
      font-style: italic;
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
      transition: border-color 0.3s ease;
    }

    .form-input:focus {
      border-color: var(--accent-color);
      outline: none;
    }

    .btn-login {
      background-color: var(--accent-color);
      color: var(--bg-dark);
      font-weight: 700;
      border-radius: 4px;
      padding: 0.75rem 1.5rem;
      width: 100%;
      font-size: 1rem;
      transition: all 0.2s ease;
      cursor: pointer;
      border: none;
    }

    .btn-login:hover {
      opacity: 0.8;
    }

    .error-message {
      background-color: #dc2626;
      color: white;
      padding: 0.75rem;
      border-radius: 4px;
      margin-bottom: 1rem;
      font-size: 0.875rem;
    }

    .demo-credentials {
      background-color: #1a1a1a;
      border: 1px solid var(--border-color);
      border-radius: 4px;
      padding: 1rem;
      margin-top: 1.5rem;
      font-size: 0.875rem;
    }

    .demo-credentials h4 {
      color: var(--accent-color);
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .demo-credentials p {
      color: var(--text-secondary);
      margin: 0.25rem 0;
    }
  </style>
</head>
<body>
        <div class="login-container">
            <div class="logo-container" style="text-align: center; margin-bottom: 1rem;">
                <img src="assets/img/logo-klasea.png" alt="Klase A Logo" style="max-width: 250px; height: auto; display: block; margin: 0 auto;">
            </div>
            <p class="subtitle">Marcando tendencia.</p>
    
    <?php if (!empty($error_message)): ?>
      <div class="error-message">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        <?php echo htmlspecialchars($error_message); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label for="email" class="form-label">
          <i class="fas fa-envelope mr-2"></i>Email
        </label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          class="form-input" 
          placeholder="su@email.com"
          value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
          required
        >
      </div>

      <div class="form-group">
        <label for="password" class="form-label">
          <i class="fas fa-lock mr-2"></i>Contraseña
        </label>
        <input 
          type="password" 
          id="password" 
          name="password" 
          class="form-input" 
          placeholder="••••••••"
          required
        >
      </div>

      <button type="submit" class="btn-login">
        <i class="fas fa-sign-in-alt mr-2"></i>
        Acceder al Panel
      </button>
    </form>
  </div>
</body>
</html>