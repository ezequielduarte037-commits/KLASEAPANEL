<?php
// Configuración para hosting de producción
// Ajustar estos valores según tu proveedor de hosting

// Configuración de base de datos para hosting
define('DB_HOST', 'localhost'); // Cambiar por el host de tu proveedor
define('DB_NAME', 'id12345678_klasea_clients'); // Cambiar por tu nombre de BD
define('DB_USER', 'id12345678_klasea'); // Cambiar por tu usuario de BD
define('DB_PASS', 'tu_password_aqui'); // Cambiar por tu contraseña
define('DB_CHARSET', 'utf8mb4');

// Configuración de sesiones para producción
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1); // Solo HTTPS en producción
ini_set('session.cookie_samesite', 'Strict');

// Configuración de errores para producción
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

// Configuración de zona horaria
date_default_timezone_set('America/Argentina/Buenos_Aires');

/**
 * Función para obtener conexión a la base de datos
 * @return PDO Conexión a la base de datos
 */
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Error de conexión a la base de datos: " . $e->getMessage());
        die("Error de conexión a la base de datos. Por favor, contacte al administrador.");
    }
}

/**
 * Función para verificar si el usuario está autenticado
 * @return bool True si el usuario está autenticado, false en caso contrario
 */
function isUserAuthenticated() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Función para redirigir a usuarios no autenticados
 * @param string $redirectTo URL a la que redirigir (por defecto: login.php)
 */
function requireAuth($redirectTo = 'login.php') {
    if (!isUserAuthenticated()) {
        header("Location: $redirectTo");
        exit();
    }
}

/**
 * Función para obtener datos del usuario actual
 * @return array|null Datos del usuario o null si no está autenticado
 */
function getCurrentUser() {
    if (!isUserAuthenticated()) {
        return null;
    }
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT id, nombre_completo, email, modelo_barco, imagen_unidad FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error al obtener datos del usuario: " . $e->getMessage());
        return null;
    }
}

/**
 * Función para sanitizar datos de entrada
 * @param string $data Datos a sanitizar
 * @return string Datos sanitizados
 */
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Función para generar hash de contraseña
 * @param string $password Contraseña en texto plano
 * @return string Hash de la contraseña
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Función para verificar contraseña
 * @param string $password Contraseña en texto plano
 * @param string $hash Hash almacenado
 * @return bool True si la contraseña es correcta
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
