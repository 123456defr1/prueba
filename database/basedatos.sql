-- ========================================================== 
-- SISTEMA DE GESTIÓN DE IGLESIA
-- Base de datos para administración de departamentos, eventos,
-- campamentos, mensajería y gestión de miembros
-- ========================================================== 

DROP DATABASE IF EXISTS iglesia;
CREATE DATABASE IF NOT EXISTS iglesia;
USE iglesia;

-- ========================================================== 
-- 1. ESTRUCTURA ORGANIZACIONAL
-- ========================================================== 

-- Departamentos (Juvenil, Infantil, Femenil)
CREATE TABLE departamento (
    iddepartamento INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Distritos por departamento
CREATE TABLE distrito (
    iddistrito INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    iddepartamento INT,
    FOREIGN KEY (iddepartamento) REFERENCES departamento(iddepartamento)
);

-- Iglesias por distrito
CREATE TABLE iglesia (
    idiglesia INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    iddistrito INT,
    FOREIGN KEY (iddistrito) REFERENCES distrito(iddistrito)
);

-- ========================================================== 
-- 2. GESTIÓN DE PERSONAS
-- ========================================================== 

-- Catálogo de tallas
CREATE TABLE talla_de_camisa (
    idtalla_de_camisa INT AUTO_INCREMENT PRIMARY KEY,
    talla VARCHAR(10) NOT NULL
);

-- Registro de personas
CREATE TABLE persona (
    idpersona INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    genero ENUM('Masculino','Femenino') NOT NULL,
    fecha_nacimiento DATE,
    edad INT,
    idtalla_de_camisa INT,
    telefono VARCHAR(20),
    dui VARCHAR(10),
    iddistrito INT NULL,
    FOREIGN KEY (idtalla_de_camisa) REFERENCES talla_de_camisa(idtalla_de_camisa),
    FOREIGN KEY (iddistrito) REFERENCES distrito(iddistrito) ON DELETE SET NULL
);

CREATE INDEX idx_persona_distrito ON persona(iddistrito);

-- Directiva por departamento
CREATE TABLE directiva (
    iddirectiva INT AUTO_INCREMENT PRIMARY KEY,
    idpersona INT NOT NULL,
    iddepartamento INT NOT NULL,
    cargo VARCHAR(100) NOT NULL,
    fecha_inicio DATE,
    fecha_fin DATE,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (idpersona) REFERENCES persona(idpersona),
    FOREIGN KEY (iddepartamento) REFERENCES departamento(iddepartamento),
    UNIQUE KEY persona_departamento_activo (idpersona, iddepartamento, activo)
);

CREATE INDEX idx_directiva_departamento ON directiva(iddepartamento, activo);

-- ========================================================== 
-- 3. SISTEMA DE USUARIOS Y AUTENTICACIÓN
-- ========================================================== 

-- Roles de usuario
CREATE TABLE rol (
    idrol INT AUTO_INCREMENT PRIMARY KEY,
    rol VARCHAR(50) NOT NULL
);

-- Usuarios del sistema
CREATE TABLE usuario (
    idusuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    PASSWORD VARCHAR(255),
    idrol INT,
    distrito_id INT,
    iddepartamento INT NULL,
    idiglesia INT,
    persona_id INT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    FOREIGN KEY (idrol) REFERENCES rol(idrol),
    FOREIGN KEY (distrito_id) REFERENCES distrito(iddistrito),
    FOREIGN KEY (iddepartamento) REFERENCES departamento(iddepartamento) ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (idiglesia) REFERENCES iglesia(idiglesia),
    FOREIGN KEY (persona_id) REFERENCES persona(idpersona)
);

-- Verificación de email para registro
CREATE TABLE verificacion_email (
    idverificacion INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL COMMENT 'Email al que se envió el código',
    codigo VARCHAR(6) NOT NULL COMMENT 'Código de 6 dígitos enviado',
    nombre VARCHAR(255) NOT NULL COMMENT 'Nombre del usuario a registrar',
    password_hash VARCHAR(255) NOT NULL COMMENT 'Contraseña hasheada temporalmente',
    distrito_id INT NULL COMMENT 'Distrito seleccionado (opcional)',
    tipo VARCHAR(20) NOT NULL COMMENT 'registro, recuperacion_password',
    intentos INT DEFAULT 0 COMMENT 'Número de intentos fallidos',
    verificado TINYINT(1) DEFAULT 0 COMMENT '0=pendiente, 1=verificado',
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_expiracion DATETIME NOT NULL COMMENT 'Timestamp de expiración (15 minutos)',
    fecha_verificacion DATETIME NULL,
    ip_origen VARCHAR(45) NULL COMMENT 'IP desde donde se solicitó',
    
    INDEX idx_email (email),
    INDEX idx_codigo (codigo),
    INDEX idx_verificado (verificado),
    INDEX idx_expiracion (fecha_expiracion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================== 
-- 4. EVENTOS Y ACTIVIDADES
-- ========================================================== 

-- Eventos generales
CREATE TABLE evento (
    idevento INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50),
    titulo VARCHAR(150),
    descripcion TEXT,
    foto VARCHAR(255),
    lugar VARCHAR(150),
    fecha DATE,
    hora TIME,
    iddistrito INT,
    iddepartamento INT,
    creadopor INT,
    FOREIGN KEY (iddistrito) REFERENCES distrito(iddistrito),
    FOREIGN KEY (iddepartamento) REFERENCES departamento(iddepartamento),
    FOREIGN KEY (creadopor) REFERENCES usuario(idusuario)
);

-- Actividades (Campamentos y Convenciones)
CREATE TABLE actividad (
    idactividad INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    tipo ENUM('campamento', 'convencion') NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    fecha_limite_inscripcion DATE NOT NULL,
    lugar VARCHAR(200),
    costo DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    pago_minimo DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Pago mínimo o anticipo requerido para inscripción',
    estado ENUM('abierta','activo','cerrada','cerrado','finalizada','cancelado') DEFAULT 'activo',
    creadopor INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    iddepartamento INT NULL,
    iddistrito INT NULL,
    FOREIGN KEY (iddepartamento) REFERENCES departamento(iddepartamento),
    FOREIGN KEY (iddistrito) REFERENCES distrito(iddistrito),
    FOREIGN KEY (creadopor) REFERENCES usuario(idusuario)
);

-- Grupos de eventos (equipos en campamentos)
CREATE TABLE grupo_evento (
    idgrupo_evento INT AUTO_INCREMENT PRIMARY KEY,
    idactividad INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    lider_persona_id INT NULL,
    FOREIGN KEY (idactividad) REFERENCES actividad(idactividad) ON DELETE CASCADE,
    FOREIGN KEY (lider_persona_id) REFERENCES persona(idpersona)
);

CREATE INDEX idx_grupos_actividad ON grupo_evento(idactividad);

-- Programa diario de actividades
CREATE TABLE programa_dia (
    idprograma INT AUTO_INCREMENT PRIMARY KEY,
    idactividad INT NOT NULL,
    dia DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT,
    tipo_actividad ENUM('culto', 'taller', 'recreacion', 'comida', 'reunion', 'otro') DEFAULT 'otro',
    ubicacion VARCHAR(150) NULL,
    responsable_idusuario INT NULL,
    orden INT DEFAULT 0,
    FOREIGN KEY (idactividad) REFERENCES actividad(idactividad) ON DELETE CASCADE,
    FOREIGN KEY (responsable_idusuario) REFERENCES usuario(idusuario)
);

CREATE INDEX idx_programa_dia ON programa_dia(idactividad, dia);

-- ========================================================== 
-- 5. INSCRIPCIONES Y PAGOS
-- ========================================================== 

-- Inscripciones a actividades
CREATE TABLE inscripcion (
    idinscripcion INT AUTO_INCREMENT PRIMARY KEY,
    idactividad INT NOT NULL,
    idpersona INT NOT NULL,
    inscrito_por_usuario_id INT NULL,
    metodo_pago ENUM('wompi_online', 'efectivo_fisico', 'exento') NOT NULL DEFAULT 'efectivo_fisico',
    estado_pago ENUM('pendiente', 'pagado', 'validado') DEFAULT 'pendiente',
    monto_pagado DECIMAL(10,2),
    comprobante_pago VARCHAR(255) NULL COMMENT 'Ruta del archivo de comprobante de pago subido por el usuario',
    codigo_confirmacion VARCHAR(20) UNIQUE,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idactividad) REFERENCES actividad(idactividad) ON DELETE CASCADE,
    FOREIGN KEY (idpersona) REFERENCES persona(idpersona),
    FOREIGN KEY (inscrito_por_usuario_id) REFERENCES usuario(idusuario),
    UNIQUE KEY unica_inscripcion (idactividad, idpersona)
);

CREATE INDEX idx_inscripciones_actividad ON inscripcion(idactividad, estado_pago);

-- Asignación de inscripciones a grupos
CREATE TABLE inscripcion_grupo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idinscripcion INT NOT NULL,
    idgrupo_evento INT NOT NULL,
    fecha_asignacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idinscripcion) REFERENCES inscripcion(idinscripcion) ON DELETE CASCADE,
    FOREIGN KEY (idgrupo_evento) REFERENCES grupo_evento(idgrupo_evento) ON DELETE CASCADE,
    UNIQUE KEY unica_inscripcion_grupo (idinscripcion)
);

CREATE INDEX idx_inscripcion_grupo ON inscripcion_grupo(idinscripcion);

-- ========================================================== 
-- 6. SISTEMA DE MENSAJERÍA
-- ========================================================== 

-- Mensajes broadcast (general, distrito, departamento)
CREATE TABLE mensajes (
    idmensaje INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    contenido TEXT NOT NULL,
    enviado_por INT NOT NULL,
    tipo_envio ENUM('general', 'distrito', 'departamento') NOT NULL,
    iddistrito INT NULL,
    iddepartamento INT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enviado_por) REFERENCES usuario(idusuario),
    FOREIGN KEY (iddistrito) REFERENCES distrito(iddistrito),
    FOREIGN KEY (iddepartamento) REFERENCES departamento(iddepartamento)
);

CREATE INDEX idx_mensajes_distrito ON mensajes(iddistrito, fecha_envio);

-- Bandeja de mensajes recibidos por usuario
CREATE TABLE mensajes_recibidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idmensaje INT NOT NULL,
    idusuario INT NOT NULL,
    leido BOOLEAN DEFAULT FALSE,
    fecha_lectura TIMESTAMP NULL,
    FOREIGN KEY (idmensaje) REFERENCES mensajes(idmensaje) ON DELETE CASCADE,
    FOREIGN KEY (idusuario) REFERENCES usuario(idusuario) ON DELETE CASCADE,
    UNIQUE KEY mensaje_usuario (idmensaje, idusuario),
    INDEX idx_usuario_leido (idusuario, leido)
);

-- Respuestas a mensajes (sistema de conversación)
CREATE TABLE respuestas_mensaje (
    idrespuesta INT AUTO_INCREMENT PRIMARY KEY,
    idmensaje INT NOT NULL,
    idusuario INT NOT NULL,
    contenido TEXT NOT NULL,
    fecha_respuesta DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idmensaje) REFERENCES mensajes(idmensaje) ON DELETE CASCADE,
    FOREIGN KEY (idusuario) REFERENCES usuario(idusuario) ON DELETE CASCADE,
    INDEX idx_mensaje (idmensaje),
    INDEX idx_fecha (fecha_respuesta)
);

-- Conversaciones (chats individuales, grupales o de campamento)
CREATE TABLE conversaciones (
    idconversacion INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    tipo ENUM('individual', 'grupo', 'campamento') DEFAULT 'grupo',
    descripcion TEXT,
    idactividad INT NULL,
    iddistrito INT NULL,
    creado_por INT NOT NULL,
    asignado_a INT NULL,
    estado ENUM('abierto','en_progreso','cerrado') DEFAULT 'abierto',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (creado_por) REFERENCES usuario(idusuario),
    FOREIGN KEY (asignado_a) REFERENCES usuario(idusuario),
    FOREIGN KEY (idactividad) REFERENCES actividad(idactividad) ON DELETE CASCADE,
    FOREIGN KEY (iddistrito) REFERENCES distrito(iddistrito) ON DELETE SET NULL
) COMMENT = 'Tabla de conversaciones con soporte para chats por distrito en campamentos';

CREATE INDEX idx_conversacion_campamento_distrito ON conversaciones(idactividad, iddistrito, tipo);

-- Mensajes dentro de conversaciones
CREATE TABLE mensajes_conversacion (
    idmensaje INT AUTO_INCREMENT PRIMARY KEY,
    idconversacion INT NOT NULL,
    id_emisor INT NOT NULL,
    mensaje TEXT NOT NULL,
    archivo VARCHAR(255) NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idconversacion) REFERENCES conversaciones(idconversacion) ON DELETE CASCADE,
    FOREIGN KEY (id_emisor) REFERENCES usuario(idusuario)
);

-- Participantes en conversaciones
CREATE TABLE participantes_conversacion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idconversacion INT NOT NULL,
    idusuario INT NOT NULL,
    FOREIGN KEY (idconversacion) REFERENCES conversaciones(idconversacion) ON DELETE CASCADE,
    FOREIGN KEY (idusuario) REFERENCES usuario(idusuario),
    UNIQUE KEY unico_participante (idconversacion, idusuario)
);

-- Notificaciones de mensajes en conversaciones
CREATE TABLE notificaciones_mensajes (
    idnotificacion INT AUTO_INCREMENT PRIMARY KEY,
    idusuario INT NOT NULL,
    idconversacion INT NOT NULL,
    idmensaje INT NULL,
    mensaje VARCHAR(255),
    leido BOOLEAN DEFAULT FALSE,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_lectura TIMESTAMP NULL,
    FOREIGN KEY (idusuario) REFERENCES usuario(idusuario),
    FOREIGN KEY (idconversacion) REFERENCES conversaciones(idconversacion),
    FOREIGN KEY (idmensaje) REFERENCES mensajes_conversacion(idmensaje)
);

-- Historial de cambios en conversaciones
CREATE TABLE historial_conversacion (
    idhistorial INT AUTO_INCREMENT PRIMARY KEY,
    idconversacion INT NOT NULL,
    estado_anterior ENUM('abierto','en_progreso','cerrado'),
    nuevo_estado ENUM('abierto','en_progreso','cerrado'),
    cambiado_por INT NOT NULL,
    fecha_cambio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idconversacion) REFERENCES conversaciones(idconversacion),
    FOREIGN KEY (cambiado_por) REFERENCES usuario(idusuario)
);

-- ========================================================== 
-- 7. NOTIFICACIONES DEL SISTEMA
-- ========================================================== 

CREATE TABLE notificacion (
    idnotificacion INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('confirmacion_pago', 'recordatorio_campamento', 'codigo_generado', 'pago_validado', 'inscripcion_exitosa', 'mensaje_general') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    mensaje TEXT NOT NULL,
    idusuario_destino INT NOT NULL,
    idactividad INT NULL,
    idinscripcion INT NULL,
    leido BOOLEAN DEFAULT FALSE,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_lectura TIMESTAMP NULL,
    FOREIGN KEY (idusuario_destino) REFERENCES usuario(idusuario) ON DELETE CASCADE,
    FOREIGN KEY (idactividad) REFERENCES actividad(idactividad) ON DELETE CASCADE,
    FOREIGN KEY (idinscripcion) REFERENCES inscripcion(idinscripcion) ON DELETE CASCADE
);

CREATE INDEX idx_notificaciones_usuario ON notificacion(idusuario_destino, leido);

-- ========================================================== 
-- 8. CONTENIDO Y RECURSOS
-- ========================================================== 

-- Documentos del sistema
CREATE TABLE documentos (
    iddocumentos INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    archivo VARCHAR(255) NOT NULL,
    descripcion TEXT,
    tipo ENUM('pdf','doc','docx','xls','xlsx','ppt','pptx','otro') DEFAULT 'pdf',
    visible_publico BOOLEAN DEFAULT FALSE,
    creadopor INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creadopor) REFERENCES usuario(idusuario)
);

-- Escuela Sabática
CREATE TABLE escuela_sabatica (
    idescuela_sabatica INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    tipo ENUM('juvenil', 'femenil', 'infantil', 'general') NOT NULL,
    trimestre ENUM('primer', 'segundo', 'tercer', 'cuarto') DEFAULT NULL,
    anio YEAR DEFAULT NULL,
    archivo VARCHAR(255),
    creado_por_usuario_id INT,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creado_por_usuario_id) REFERENCES usuario(idusuario)
);

-- Localidades e iglesias
CREATE TABLE localidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    departamento VARCHAR(100) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    direccion TEXT,
    lat DECIMAL(10, 6) NOT NULL,
    lng DECIMAL(10, 6) NOT NULL,
    foto VARCHAR(500) NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Prédicas
CREATE TABLE predicas (
    idpredica INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT,
    url_youtube TEXT NOT NULL,
    miniatura VARCHAR(255),
    predicador VARCHAR(150),
    creadopor INT,
    fecha_publicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (creadopor) REFERENCES usuario(idusuario)
);

-- ========================================================== 
-- 9. DATOS INICIALES
-- ========================================================== 

-- Departamentos
INSERT INTO departamento (nombre) VALUES 
('juvenil'), 
('infantil'), 
('femenil');

-- Distritos
INSERT INTO distrito (nombre, iddepartamento) VALUES 
('Distrito 1', 1), 
('Distrito 1', 2), 
('Distrito 1', 3);

-- Tallas
INSERT INTO talla_de_camisa (talla) VALUES 
('S'), ('M'), ('L'), ('XL');

-- Roles
INSERT INTO rol (rol) VALUES 
('nacional'), 
('distrital'), 
('miembro'), 
('admin');

-- Personas de ejemplo


-- Usuario admin
INSERT INTO usuario (nombre, email, PASSWORD, idrol, distrito_id, persona_id) VALUES 
('fernando peñate', 'fernando.penate@itca.edu.sv', '123', 4, 1, 1),;

-- Escuela Sabática
INSERT INTO escuela_sabatica (nombre, tipo, trimestre, anio, archivo, creado_por_usuario_id) VALUES 
('Escuela Sabática Juvenil Q3 2025', 'juvenil', 'tercer', 2025, NULL, 1);

-- Localidades
INSERT INTO localidades (nombre, departamento, ciudad, direccion, lat, lng) VALUES 
('Iglesia Santa Ana', 'Santa Ana', 'Santa Ana', 'Centro Santa Ana', 13.9942, -89.5597);

-- Directiva
INSERT INTO directiva (idpersona, iddepartamento, cargo, fecha_inicio, activo) VALUES
(1, 1, 'Presidente Juvenil', '2025-01-01', TRUE),
(2, 1, 'Secretario Juvenil', '2025-01-01', TRUE);

-- Actividad de ejemplo (Campamento)
INSERT INTO actividad 
(nombre, tipo, descripcion, fecha_inicio, fecha_fin, fecha_limite_inscripcion, lugar, costo, pago_minimo, iddepartamento, creadopor)
VALUES
('Campamento Juvenil 2026', 'campamento', 'Campamento anual del departamento juvenil', '2025-12-15', '2025-12-18', '2025-12-01', 'Centro Recreativo La Montaña', 50.00, 25.00, 1, 1);

-- Grupos para el campamento
INSERT INTO grupo_evento (idactividad, nombre) VALUES
(1, 'Equipo Rojo'),
(1, 'Equipo Azul'),
(1, 'Equipo Verde');

-- Programa del campamento
INSERT INTO programa_dia 
(idactividad, titulo, descripcion, dia, hora_inicio, hora_fin, tipo_actividad, orden)
VALUES
(1, 'Culto de Apertura', 'Bienvenida al campamento', '2025-12-15', '19:00:00', '21:00:00', 'culto', 1),
(1, 'Desayuno', 'Desayuno grupal', '2025-12-16', '07:00:00', '08:00:00', 'comida', 2),
(1, 'Taller de Liderazgo', 'Desarrollo de líderes juveniles', '2025-12-16', '09:00:00', '11:00:00', 'taller', 3);

CREATE TABLE IF NOT EXISTS galeria_evento (
    idgaleria INT AUTO_INCREMENT PRIMARY KEY,
    idevento INT NOT NULL,
    foto VARCHAR(255) NOT NULL COMMENT 'Ruta de la imagen',
    descripcion TEXT NULL COMMENT 'Descripción opcional de la foto',
    orden INT DEFAULT 0 COMMENT 'Orden de visualización',
    fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idevento) REFERENCES evento(idevento) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Crear índice para mejorar rendimiento
CREATE INDEX idx_galeria_evento ON galeria_evento(idevento, orden);

-- Galería Multimedia (Fotos y Videos de Campamentos)
CREATE TABLE IF NOT EXISTS galeria_multimedia (
    idmultimedia INT AUTO_INCREMENT PRIMARY KEY,
    idactividad INT NOT NULL,
    tipo ENUM('foto', 'video') NOT NULL,
    titulo VARCHAR(255) NULL,
    url_archivo VARCHAR(255) NOT NULL,
    subido_por_usuario_id INT NULL,
    fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idactividad) REFERENCES actividad(idactividad) ON DELETE CASCADE,
    FOREIGN KEY (subido_por_usuario_id) REFERENCES usuario(idusuario) ON DELETE SET NULL,
    INDEX idx_galeria_actividad (idactividad),
    INDEX idx_galeria_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
