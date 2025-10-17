<?php
require_once 'config_simple.php';

// Destruir la sesion
session_destroy();

// Redirigir al login
header('Location: login.php');
exit();
?>