CREATE DATABASE IF NOT EXISTS eventos_tech;
USE eventos_tech;

DROP TABLE IF EXISTS eventos;

CREATE TABLE eventos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  fecha DATE NOT NULL,
  descripcion TEXT,
  lugar VARCHAR(100),
  capacidad INT
);

INSERT INTO eventos (nombre, fecha, descripcion, lugar, capacidad) VALUES
('Taller de Introducción a PHP', '2026-05-10', 'Taller práctico para aprender bases de PHP: variables, formularios y sesiones.', 'Laboratorio 2', 30),
('Charla: Inteligencia Artificial en 2026', '2026-05-18', 'Charla académica sobre tendencias de IA, ética y aplicaciones en la industria.', 'Auditorio Principal', 120),
('Hackathon Universitario', '2026-06-02', 'Competencia de 8 horas para crear un prototipo tecnológico en equipos.', 'Sala de Innovación', 60),
('Meetup de Bootstrap 5', '2026-06-15', 'Diseño de interfaces responsivas con componentes y utilidades de Bootstrap.', 'Aula 101', 50);

