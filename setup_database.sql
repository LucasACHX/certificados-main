CREATE DATABASE infouna_certificados CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE infouna_certificados;

CREATE TABLE certificados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    dni VARCHAR(15) NOT NULL,
    grado VARCHAR(200) NOT NULL,
    tipo_certificado ENUM('Diplomado', 'Certificado') NOT NULL,
    nro_registro VARCHAR(50) NOT NULL,
    fecha DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Lo que sigue es lo que deberia implementarse

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    accion VARCHAR(100) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);



CREATE USER 'infouna_php'@'localhost' IDENTIFIED BY 'infouna2026';
GRANT ALL PRIVILEGES ON infouna_certificados.* TO 'infouna_php'@'localhost';
FLUSH PRIVILEGES;
