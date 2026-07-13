CREATE DATABASE IF NOT EXISTS consultorio;
USE consultorio;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    clave VARCHAR(50) NOT NULL,
    rol ENUM('doctor','enfermero') NOT NULL
);

INSERT INTO usuarios (usuario, clave, rol) VALUES
('dr.juarez', '1234', 'doctor'),
('enfermera.maria', 'abcd', 'enfermero');

CREATE TABLE IF NOT EXISTS pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    apellido VARCHAR(100),
    ci VARCHAR(20),
    fecha_nacimiento DATE,
    telefono VARCHAR(20)
);

CREATE TABLE IF NOT EXISTS citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT,
    fecha_hora DATETIME,
    motivo VARCHAR(255),
    estado ENUM('pendiente','atendida','cancelada') DEFAULT 'pendiente',
    usuario_id INT,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);