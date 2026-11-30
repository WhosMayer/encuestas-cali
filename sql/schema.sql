CREATE DATABASE IF NOT EXISTS encuestas_cali CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE encuestas_cali;

CREATE TABLE IF NOT EXISTS puntos (
    comuna TINYINT UNSIGNED PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    latitud DECIMAL(9,6) NOT NULL,
    longitud DECIMAL(9,6) NOT NULL
);

INSERT INTO puntos (comuna, nombre, latitud, longitud) VALUES
(1,'Punto Comuna 1',3.469100,-76.562000),(6,'Punto Comuna 6',3.492000,-76.501000),
(7,'Punto Comuna 7',3.466000,-76.486000),(13,'Punto Comuna 13',3.422000,-76.485000),
(14,'Punto Comuna 14',3.419000,-76.475000),(20,'Punto Comuna 20',3.414000,-76.549000),
(21,'Punto Comuna 21',3.426000,-76.463000),(17,'Oficina principal',3.383000,-76.535000)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), latitud = VALUES(latitud), longitud = VALUES(longitud);

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    rol ENUM('administrador','ventanilla','encuestador','calidad','enrutador') NOT NULL,
    punto TINYINT UNSIGNED NULL,
    FOREIGN KEY (punto) REFERENCES puntos(comuna)
);

CREATE TABLE IF NOT EXISTS solicitudes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(160) NOT NULL,
    apellidos VARCHAR(160) NOT NULL,
    celular CHAR(10) NOT NULL,
    direccion VARCHAR(160) NOT NULL,
    direccion_hash CHAR(64) NULL,
    zona ENUM('urbana','rural') NOT NULL,
    comuna TINYINT UNSIGNED NULL,
    barrio VARCHAR(120) NULL,
    corregimiento VARCHAR(120) NULL,
    latitud DECIMAL(9,6) NOT NULL,
    longitud DECIMAL(9,6) NOT NULL,
    fecha DATETIME NOT NULL,
    creado_por INT UNSIGNED NOT NULL,
    punto TINYINT UNSIGNED NOT NULL,
    UNIQUE INDEX uq_solicitudes_direccion_hash (direccion_hash),
    INDEX (fecha, id),
    FOREIGN KEY (creado_por) REFERENCES usuarios(id),
    FOREIGN KEY (punto) REFERENCES puntos(comuna)
);

CREATE TABLE IF NOT EXISTS rutas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fecha_ruta DATE NOT NULL,
    encuestador_id INT UNSIGNED NOT NULL,
    punto_entrega TINYINT UNSIGNED NOT NULL,
    creada_por INT UNSIGNED NOT NULL,
    creada_en DATETIME NOT NULL,
    entregada_en DATETIME NULL,
    entregada_por INT UNSIGNED NULL,
    estado ENUM('generada','entregada') NOT NULL DEFAULT 'generada',
    INDEX (fecha_ruta, estado),
    FOREIGN KEY (encuestador_id) REFERENCES usuarios(id),
    FOREIGN KEY (punto_entrega) REFERENCES puntos(comuna),
    FOREIGN KEY (creada_por) REFERENCES usuarios(id),
    FOREIGN KEY (entregada_por) REFERENCES usuarios(id)
);

CREATE TABLE IF NOT EXISTS ruta_solicitudes (
    ruta_id INT UNSIGNED NOT NULL,
    solicitud_id INT UNSIGNED NOT NULL,
    orden TINYINT UNSIGNED NOT NULL,
    PRIMARY KEY (ruta_id, solicitud_id),
    UNIQUE KEY uq_solicitud_asignada (solicitud_id),
    FOREIGN KEY (ruta_id) REFERENCES rutas(id) ON DELETE CASCADE,
    FOREIGN KEY (solicitud_id) REFERENCES solicitudes(id)
);

CREATE TABLE IF NOT EXISTS encuestas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    solicitud_id INT UNSIGNED NOT NULL,
    encuestador_id INT UNSIGNED NOT NULL,
    realizada_en DATETIME NOT NULL,
    nombre_jefe VARCHAR(160) NOT NULL,
    documento_jefe VARCHAR(12) NOT NULL,
    nacimiento_jefe DATE NOT NULL,
    personas_hogar TINYINT UNSIGNED NOT NULL,
    menores TINYINT UNSIGNED NOT NULL,
    vivienda ENUM('propia','arriendo','familiar','otra') NOT NULL,
    estrato TINYINT UNSIGNED NOT NULL,
    ocupacion ENUM('empleado','independiente','desempleado','pensionado','hogar') NOT NULL,
    ingresos INT UNSIGNED NOT NULL,
    observaciones VARCHAR(500) NULL,
    estado ENUM('pendiente','apto','no_apto') NOT NULL DEFAULT 'pendiente',
    revisada_por INT UNSIGNED NULL,
    revisada_en DATETIME NULL,
    observacion_calidad VARCHAR(500) NULL,
    UNIQUE KEY uq_encuesta_solicitud (solicitud_id),
    INDEX (estado, realizada_en),
    FOREIGN KEY (solicitud_id) REFERENCES solicitudes(id),
    FOREIGN KEY (encuestador_id) REFERENCES usuarios(id),
    FOREIGN KEY (revisada_por) REFERENCES usuarios(id)
);

CREATE TABLE IF NOT EXISTS encuesta_menores (
    encuesta_id INT UNSIGNED NOT NULL,
    orden TINYINT UNSIGNED NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    PRIMARY KEY (encuesta_id, orden),
    FOREIGN KEY (encuesta_id) REFERENCES encuestas(id) ON DELETE CASCADE
);
