CREATE DATABASE IF NOT EXISTS liga CHARACTER SET utf8mb4;
USE liga;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE equipos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL UNIQUE,
  ciudad VARCHAR(80) NOT NULL
);

CREATE TABLE jugadores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  equipo_id INT NOT NULL,
  nombre VARCHAR(80) NOT NULL,
  numero INT NOT NULL,
  posicion VARCHAR(20) NOT NULL,
  UNIQUE (equipo_id, numero),
  FOREIGN KEY (equipo_id) REFERENCES equipos(id) ON DELETE CASCADE
);

CREATE TABLE partidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  local_id INT NOT NULL,
  visitante_id INT NOT NULL,
  fecha DATE NOT NULL,
  puntos_local INT NULL,
  puntos_visitante INT NULL,
  FOREIGN KEY (local_id) REFERENCES equipos(id),
  FOREIGN KEY (visitante_id) REFERENCES equipos(id)
);
