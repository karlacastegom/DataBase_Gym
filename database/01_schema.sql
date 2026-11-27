-- Esquema · Base de datos: gimnasio (MySQL 5.7+ / MariaDB 10.3+)
DROP DATABASE IF EXISTS gimnasio;
CREATE DATABASE gimnasio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gimnasio;

CREATE TABLE planes (
  id_plan INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  precio_mensual DECIMAL(8,2) NOT NULL,
  duracion_meses TINYINT NOT NULL,
  descripcion VARCHAR(200)
) ENGINE=InnoDB;

CREATE TABLE entrenadores (
  id_entrenador INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  apellidos VARCHAR(80) NOT NULL,
  especialidad VARCHAR(60) NOT NULL,
  telefono VARCHAR(15)
) ENGINE=InnoDB;

-- ENTIDAD FUERTE
CREATE TABLE socios (
  id_socio INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  apellido_paterno VARCHAR(60) NOT NULL,
  apellido_materno VARCHAR(60),
  fecha_nacimiento DATE NOT NULL,
  genero ENUM('M','F','O') NOT NULL,
  telefono VARCHAR(15) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  direccion VARCHAR(150),
  fecha_inscripcion DATE NOT NULL,
  estatus ENUM('activo','inactivo','suspendido') NOT NULL DEFAULT 'activo',
  id_plan INT NOT NULL,
  id_entrenador INT NULL,
  FOREIGN KEY (id_plan) REFERENCES planes(id_plan) ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (id_entrenador) REFERENCES entrenadores(id_entrenador) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ENTIDAD DÉBIL (relación identificadora: PK compuesta con la FK de socios)
CREATE TABLE evaluaciones_fisicas (
  id_socio INT NOT NULL,
  num_evaluacion INT NOT NULL,
  fecha DATE NOT NULL,
  peso_kg DECIMAL(5,2) NOT NULL,
  estatura_cm SMALLINT NOT NULL,
  porcentaje_grasa DECIMAL(4,1),
  presion_arterial VARCHAR(10),
  objetivo ENUM('bajar_peso','ganar_masa','resistencia','salud') NOT NULL,
  observaciones VARCHAR(255),
  PRIMARY KEY (id_socio, num_evaluacion),
  FOREIGN KEY (id_socio) REFERENCES socios(id_socio) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
