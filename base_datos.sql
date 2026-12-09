ssCREATE DATABASE IF NOT EXISTS encuesta_moviles CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE encuesta_moviles;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    edad INT NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE aplicaciones (
    id_app INT AUTO_INCREMENT PRIMARY KEY,
    nombre_app VARCHAR(100) NOT NULL UNIQUE,
    categoria ENUM('productiva', 'no_productiva') NOT NULL,
    activa TINYINT(1) DEFAULT 1
);
select * from usuarios;
select * from encuestas;
select * from detalle_encuesta;
DELETE FROM usuarios
WHERE id_usuario = 2;

CREATE TABLE encuestas (
    id_encuesta INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_respuesta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);
CREATE TABLE detalle_encuesta (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_encuesta INT NOT NULL,
    id_app INT NOT NULL,
    horas_diarias DECIMAL(4,2) NOT NULL,
    FOREIGN KEY (id_encuesta) REFERENCES encuestas(id_encuesta) ON DELETE CASCADE,
    FOREIGN KEY (id_app) REFERENCES aplicaciones(id_app) ON DELETE CASCADE
);

INSERT INTO usuarios (nombre, correo, password_hash, rol, edad) VALUES 
('Administrador', 'admin@gmail.com', '$10$54T1fSp0ymsEyES5C8af4uiQ9hM0QrjbabbfmwZk0emaSJUspctqK', 'admin', 20);

INSERT INTO aplicaciones (nombre_app, categoria) VALUES 
('TikTok', 'no_productiva'),
('Instagram', 'no_productiva'),
('WhatsApp', 'no_productiva'),
('Google Classroom', 'productiva'),
('Duolingo', 'productiva');