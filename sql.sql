CREATE TABLE usuarios (
    usuario_id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Apellido VARCHAR(100) NOT NULL,
    Correo VARCHAR(150) NOT NULL UNIQUE,
    Contraseña VARCHAR(255) NOT NULL,
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    UpdateAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE proyectos (
    proyecto_id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(150) NOT NULL,
    Descripcion TEXT,
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    UpdateAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tarifas (
    tarifa_id INT AUTO_INCREMENT PRIMARY KEY,
    Valor DECIMAL(10,2) NOT NULL,
    Titulo VARCHAR(150) NOT NULL,
    Descripcion TEXT,
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    UpdateAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE UsuariosXProyecto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    proyecto_id INT NOT NULL,
    tarifa_id INT,
    CONSTRAINT fk_uxp_usuario 
        FOREIGN KEY (usuario_id) REFERENCES usuarios(usuario_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_uxp_proyecto 
        FOREIGN KEY (proyecto_id) REFERENCES proyectos(proyecto_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_uxp_tarifa 
        FOREIGN KEY (tarifa_id) REFERENCES tarifas(tarifa_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tareas (
    tarea_id INT AUTO_INCREMENT PRIMARY KEY,
    Titulo VARCHAR(150) NOT NULL,
    Descripcion TEXT,
    createdAt DATETIME DEFAULT CURRENT_TIMESTAMP,
    UpdateAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE TareasXproyectos (
    idTareasproyectos INT AUTO_INCREMENT PRIMARY KEY,
    tarea_id INT NOT NULL,
    proyecto_id INT NOT NULL,
    usuario_id INT NOT NULL,
    CONSTRAINT fk_txp_tarea 
        FOREIGN KEY (tarea_id) REFERENCES tareas(tarea_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_txp_proyecto 
        FOREIGN KEY (proyecto_id) REFERENCES proyectos(proyecto_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_txp_usuario 
        FOREIGN KEY (usuario_id) REFERENCES usuarios(usuario_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO usuarios (Nombre, Apellido, Correo, Contraseña)
VALUES 
('Juan', 'Pérez', 'juan.perez@email.com', '123456'),
('María', 'Gómez', 'maria.gomez@email.com', 'abcdef'),
('Carlos', 'Rodríguez', 'carlos.rodriguez@email.com', 'qwerty'),
('Ana', 'López', 'ana.lopez@email.com', 'pass123'),
('Luis', 'Martínez', 'luis.martinez@email.com', 'luis2026');

INSERT INTO proyectos (Nombre, Descripcion)
VALUES 
('Sistema de Ventas', 'Plataforma para gestionar ventas y clientes'),
('App Móvil', 'Aplicación móvil para control de tareas'),
('Sitio Web Corporativo', 'Página web institucional de la empresa'),
('Gestión de Inventario', 'Sistema para controlar inventarios de productos');

INSERT INTO tarifas (Valor, Titulo, Descripcion)
VALUES
(50.00, 'Tarifa Básica', 'Tarifa por hora estándar'),
(80.00, 'Tarifa Premium', 'Tarifa por hora avanzada'),
(100.00, 'Tarifa VIP', 'Tarifa por hora con soporte extra');

INSERT INTO UsuariosXProyecto (usuario_id, proyecto_id, tarifa_id)
VALUES
(1, 1, 1),
(1, 2, 2),
(1, 3, 1),
(1, 4, 3),
(2, 1, 2),
(2, 3, 2),
(2, 4, 1),
(2, 2, 1),
(3, 2, 1),
(3, 3, 2),
(3, 4, 2),
(4, 1, 3),
(4, 4, 1),
(4, 2, 2),
(5, 3, 1),
(5, 4, 2);

INSERT INTO tareas (Titulo, Descripcion)
VALUES
('Diseñar base de datos', 'Modelo entidad-relación del sistema'),
('Crear API', 'Desarrollo del backend REST'),
('Interfaz móvil', 'Diseño UI para la app'),
('Pruebas unitarias', 'Implementación de pruebas para backend'),
('Configurar servidor', 'Instalación y configuración de servidor web'),
('Optimizar consultas', 'Mejorar el rendimiento de las consultas SQL'),
('Diseño responsivo', 'Ajustes de UI para dispositivos móviles'),
('Documentación', 'Crear manual de usuario y documentación técnica'),
('Integración con terceros', 'Conectar APIs externas'),
('Mantenimiento y soporte', 'Soporte post-lanzamiento del sistema');

INSERT INTO TareasXproyectos (tarea_id, proyecto_id, usuario_id)
VALUES
(1, 1, 1),
(2, 1, 1),
(3, 2, 1),
(4, 2, 1),
(5, 3, 1),
(6, 4, 1),
(7, 1, 2),
(8, 3, 2),
(9, 2, 2),
(10, 4, 2),
(1, 2, 3),
(2, 3, 3),
(3, 4, 3),
(4, 3, 3),
(5, 4, 3),
(6, 2, 4),
(7, 1, 4),
(8, 2, 4),
(9, 4, 4),
(10, 3, 4),
(1, 3, 5),
(2, 4, 5),
(3, 1, 5),
(4, 2, 5),
(5, 3, 5);


CREATE INDEX idx_usuarios_usuario_id ON usuarios(usuario_id);
CREATE INDEX idx_proyectos_id ON proyectos(proyecto_id);
CREATE INDEX idx_tarifas_id ON tarifas(tarifa_id);
CREATE INDEX idx_uxp_usuario_proyecto_tarifa ON UsuariosXProyecto(usuario_id, proyecto_id, tarifa_id);
