# Panel Operativo Klase A

Sistema web completo para la gestión de paneles operativos de embarcaciones del astillero Klase A.

## 🚢 Características

- **Sistema de Autenticación**: Login seguro con PHP y MySQL
- **Panel Personalizado**: Cada usuario accede a su embarcación específica
- **Interfaz Premium**: Diseño elegante y tecnológico con Tailwind CSS
- **Funcionalidades Interactivas**:
  - Gráficos de estado en tiempo real (Chart.js)
  - Asistente técnico de IA integrado
  - Videotutoriales interactivos
  - Checklist operativo
  - Gestión de niveles (combustible, agua, batería)
- **Panel de Administración**: Gestión completa de usuarios
- **Responsive Design**: Optimizado para todos los dispositivos

## 📁 Estructura del Proyecto

```
/
├── config.php              # Configuración de base de datos
├── login.php               # Página de login
├── panel.php               # Panel principal del usuario
├── logout.php              # Cierre de sesión
├── database.sql            # Script de base de datos
├── assets/
│   ├── img/
│   │   ├── k42.jpg         # Imagen del modelo K42
│   │   └── k77.jpg         # Imagen del modelo K77
│   ├── css/                # Estilos adicionales
│   └── js/                 # JavaScript adicional
└── admin/
    ├── index.php           # Panel de administración
    ├── create_user.php     # Crear usuario
    ├── edit_user.php       # Editar usuario
    └── delete_user.php     # Eliminar usuario
```

## 🛠️ Instalación

### Requisitos
- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)

### Pasos de Instalación

1. **Clonar/Descargar el proyecto**
   ```bash
   # Copiar todos los archivos al directorio web
   ```

2. **Configurar la base de datos**
   - Crear una base de datos MySQL
   - Ejecutar el script `database.sql`
   ```sql
   mysql -u root -p < database.sql
   ```

3. **Configurar la conexión**
   - Editar `config.php`
   - Actualizar las credenciales de MySQL:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'klasea_clients');
   define('DB_USER', 'tu_usuario');
   define('DB_PASS', 'tu_contraseña');
   ```

4. **Configurar permisos**
   ```bash
   chmod 755 assets/img/
   chmod 644 *.php
   ```

5. **Acceder al sistema**
   - Abrir `login.php` en el navegador
   - Usar las credenciales de prueba:
     - **Email**: juan@example.com
     - **Contraseña**: password

## 👥 Usuarios de Prueba

| Nombre | Email | Modelo | Contraseña |
|--------|-------|--------|------------|
| Juan Pérez | juan@example.com | K42 | password |
| Ana García | ana@example.com | K77 | password |
| Carlos Rodríguez | carlos@example.com | K42 | password |
| María López | maria@example.com | K64 | password |

## 🔐 Panel de Administración

Acceder a `/admin/` con:
- **Contraseña**: admin123 (cambiar en producción)

Funcionalidades del admin:
- Ver todos los usuarios
- Crear nuevos usuarios
- Editar usuarios existentes
- Eliminar usuarios
- Estadísticas del sistema

## 🎨 Personalización

### Modelos de Embarcación Soportados
- K34, K37, K42, K43, K52, K64, K77

### Imágenes de Embarcaciones
- Ubicar imágenes en `assets/img/`
- Formatos soportados: JPG, PNG, SVG
- Nomenclatura: `k42.jpg`, `k77.jpg`, etc.

### Colores y Estilos
- Variables CSS en `:root`
- Paleta de colores personalizable
- Fuentes: Montserrat (títulos) y Roboto (texto)

## 🔧 Configuración Avanzada

### Firebase (Opcional)
Para funcionalidades en tiempo real:
1. Crear proyecto en Firebase
2. Configurar Firestore
3. Actualizar configuración en `panel.php`

### Asistente de IA
Para el asistente técnico:
1. Obtener API key de Google Gemini
2. Actualizar en `panel.php` línea 358

### Seguridad en Producción
- Cambiar contraseñas por defecto
- Usar HTTPS
- Configurar `session.cookie_secure = 1`
- Implementar autenticación robusta para admin

## 📱 Funcionalidades del Panel

### Secciones Disponibles
1. **Bienvenida**: Mensaje personalizado y imagen del barco
2. **Configuración**: Actualizar niveles de sistemas
3. **Resumen**: Gráficos de estado en tiempo real
4. **Sistema Eléctrico**: Procedimientos de energía
5. **Propulsión**: Checklist de arranque y maniobra
6. **Sistemas a Bordo**: Gestión de combustible y agua
7. **Seguridad**: Procedimientos de emergencia
8. **Tutoriales**: Videos instructivos

### Características Técnicas
- **Gráficos**: Chart.js con indicadores de color
- **Persistencia**: Datos guardados en Firebase/MySQL
- **Responsive**: Adaptable a móviles y tablets
- **Accesibilidad**: Navegación por teclado y lectores de pantalla

## 🐛 Solución de Problemas

### Error de Conexión a Base de Datos
- Verificar credenciales en `config.php`
- Confirmar que MySQL está ejecutándose
- Verificar permisos de usuario

### Problemas de Sesión
- Verificar configuración de PHP sessions
- Limpiar cookies del navegador
- Verificar permisos de directorio

### Imágenes No Cargan
- Verificar rutas en `assets/img/`
- Confirmar permisos de archivos
- Verificar formato de imagen

## 📞 Soporte

Para soporte técnico o consultas:
- Revisar logs de PHP y MySQL
- Verificar configuración del servidor
- Consultar documentación de PHP/MySQL

## 📄 Licencia

© 2025 Astillero Klase A. Todos los derechos reservados.

---

**Desarrollado con ❤️ para Klase A - Marcando tendencia.**
