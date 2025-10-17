# 🚀 Instrucciones de Despliegue - Panel Operativo Klase A

## 📋 Preparación del Proyecto

### 1. Archivos a Subir
```
klasea/
├── assets/
│   └── img/
│       ├── k42.jpg
│       └── k77.jpg
├── admin/
│   ├── index.php
│   ├── create_user.php
│   ├── edit_user.php
│   └── delete_user.php
├── config_production.php
├── config_simple.php
├── login.php
├── logout.php
├── panel.php
├── database.sql
├── database_modelos_corregido.sql
└── .htaccess
```

### 2. Configuración de Base de Datos

#### Para 000webhost:
1. Ir al panel de control de 000webhost
2. Ir a "Bases de Datos MySQL"
3. Crear nueva base de datos
4. Anotar los datos:
   - Host: `localhost`
   - Nombre BD: `id12345678_klasea_clients`
   - Usuario: `id12345678_klasea`
   - Contraseña: `tu_password`

#### Actualizar config_production.php:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'id12345678_klasea_clients'); // Tu nombre real
define('DB_USER', 'id12345678_klasea'); // Tu usuario real
define('DB_PASS', 'tu_password_real'); // Tu contraseña real
```

### 3. Cambiar Configuración en Archivos

#### En login.php, panel.php, logout.php y admin/*.php:
Cambiar:
```php
require_once 'config_simple.php';
```

Por:
```php
require_once 'config_production.php';
```

## 🌐 Opciones de Hosting Gratuito

### Opción 1: 000webhost (RECOMENDADO)
**URL:** https://000webhost.com
**Ventajas:** PHP/MySQL gratis, fácil configuración
**Pasos:**
1. Crear cuenta gratuita
2. Crear nuevo sitio web
3. Subir archivos vía File Manager
4. Crear base de datos MySQL
5. Importar database.sql y database_modelos_corregido.sql

### Opción 2: InfinityFree
**URL:** https://infinityfree.net
**Ventajas:** Sin publicidad, más rápido
**Pasos:** Similar a 000webhost

### Opción 3: Freehostia
**URL:** https://freehostia.com
**Ventajas:** 250MB gratis, soporte PHP
**Pasos:** Similar a 000webhost

## 📱 Configuración para Móviles

El panel ya está optimizado para móviles con:
- ✅ Menú hamburguesa
- ✅ Diseño responsive
- ✅ Touch-friendly
- ✅ Meta tags móviles

## 🔧 Pasos de Despliegue

### 1. Preparar Archivos
```bash
# Comprimir toda la carpeta klasea
# Subir vía File Manager del hosting
```

### 2. Configurar Base de Datos
1. Crear base de datos en el panel del hosting
2. Importar archivos SQL:
   - `database.sql` (tabla usuarios)
   - `database_modelos_corregido.sql` (configuraciones)

### 3. Actualizar Configuración
1. Editar `config_production.php` con datos reales
2. Cambiar `require_once` en todos los archivos PHP

### 4. Probar
1. Ir a `tu-sitio.com/login.php`
2. Usar credenciales de prueba:
   - Email: `admin@klasea.com`
   - Password: `admin123`

## 🚨 Solución de Problemas

### Error de Conexión a BD:
- Verificar datos en `config_production.php`
- Confirmar que la BD existe
- Verificar permisos de usuario

### Error 500:
- Verificar sintaxis PHP
- Revisar logs de error
- Confirmar que todos los archivos están subidos

### No se ven las imágenes:
- Verificar que la carpeta `assets/img/` existe
- Confirmar permisos de archivos
- Verificar rutas en el código

## 📞 Soporte

Si tienes problemas:
1. Revisar logs de error del hosting
2. Verificar configuración de base de datos
3. Confirmar que todos los archivos están subidos correctamente

## 🎯 URLs de Prueba

Una vez desplegado:
- **Login:** `tu-sitio.com/login.php`
- **Panel:** `tu-sitio.com/panel.php`
- **Admin:** `tu-sitio.com/admin/`

¡Listo para probar en producción! 🚀
