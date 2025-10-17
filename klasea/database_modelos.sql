-- Crear tabla de configuracion de modelos
CREATE TABLE IF NOT EXISTS modelo_configuracion (
  id INT AUTO_INCREMENT PRIMARY KEY,
  modelo_barco VARCHAR(50) NOT NULL,
  caracteristicas JSON NOT NULL,
  fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar configuraciones por defecto
INSERT INTO modelo_configuracion (modelo_barco, caracteristicas) VALUES
('K34', '{
  "tiene_aguas_residuales": false,
  "tiene_calefaccion": false,
  "tiene_grupo_electrogeno": false,
  "capacidad_combustible": 800,
  "capacidad_agua": 200,
  "eslora": "10.50m",
  "manga": "3.20m",
  "descripcion": "Modelo compacto ideal para navegacion costera",
  "secciones_activas": ["bienvenida", "configuracion", "resumen", "energia", "propulsion", "sistemas", "seguridad", "tutoriales"]
}'),
('K37', '{
  "tiene_aguas_residuales": false,
  "tiene_calefaccion": true,
  "tiene_grupo_electrogeno": false,
  "capacidad_combustible": 1000,
  "capacidad_agua": 300,
  "eslora": "11.20m",
  "manga": "3.50m",
  "descripcion": "Modelo intermedio con mayor comodidad",
  "secciones_activas": ["bienvenida", "configuracion", "resumen", "energia", "propulsion", "sistemas", "seguridad", "tutoriales"]
}'),
('K42', '{
  "tiene_aguas_residuales": true,
  "tiene_calefaccion": true,
  "tiene_grupo_electrogeno": true,
  "capacidad_combustible": 1200,
  "capacidad_agua": 400,
  "eslora": "12.80m",
  "manga": "3.90m",
  "descripcion": "Modelo completo con todas las comodidades",
  "secciones_activas": ["bienvenida", "configuracion", "resumen", "energia", "propulsion", "sistemas", "seguridad", "tutoriales"]
}'),
('K77', '{
  "tiene_aguas_residuales": true,
  "tiene_calefaccion": true,
  "tiene_grupo_electrogeno": true,
  "capacidad_combustible": 4200,
  "capacidad_agua": 1200,
  "eslora": "23.33m",
  "manga": "5.64m",
  "descripcion": "Modelo premium con maxima comodidad y espacio",
  "secciones_activas": ["bienvenida", "configuracion", "resumen", "energia", "propulsion", "sistemas", "seguridad", "tutoriales"]
}');
