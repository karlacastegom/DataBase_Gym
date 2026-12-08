-- PowerFit Gym v2.0 · Esquema (MySQL 8 / MariaDB 10.3+)
DROP DATABASE IF EXISTS gimnasio;
CREATE DATABASE gimnasio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gimnasio;

-- Usuarios del sistema (autenticación y roles). Las contraseñas se guardan con password_hash().
CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  usuario VARCHAR(30) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('admin','operador') NOT NULL DEFAULT 'operador',
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE planes (
  id_plan INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  precio_mensual DECIMAL(8,2) NOT NULL,
  duracion_meses TINYINT NOT NULL,
  descripcion VARCHAR(200),
  CONSTRAINT ck_plan_precio CHECK (precio_mensual >= 0)
) ENGINE=InnoDB;

-- TERCERA ENTIDAD (30 registros)
CREATE TABLE entrenadores (
  id_entrenador INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  apellidos VARCHAR(80) NOT NULL,
  especialidad VARCHAR(60) NOT NULL,
  telefono VARCHAR(15)
) ENGINE=InnoDB;

-- ENTIDAD PRINCIPAL / FUERTE (120 registros, 12 atributos sin la PK)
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
  CONSTRAINT fk_socio_plan FOREIGN KEY (id_plan) REFERENCES planes(id_plan) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_socio_entrenador FOREIGN KEY (id_entrenador) REFERENCES entrenadores(id_entrenador) ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT ck_socio_fechas CHECK (fecha_nacimiento < fecha_inscripcion)
) ENGINE=InnoDB;

-- ENTIDAD DÉBIL (77 registros): PK compuesta (id_socio, num_evaluacion) = relación identificadora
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
  CONSTRAINT fk_eval_socio FOREIGN KEY (id_socio) REFERENCES socios(id_socio) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT ck_eval_peso CHECK (peso_kg BETWEEN 20 AND 300),
  CONSTRAINT ck_eval_estatura CHECK (estatura_cm BETWEEN 100 AND 250)
) ENGINE=InnoDB;

-- Índices para filtros y ordenamientos frecuentes
CREATE INDEX idx_socios_estatus ON socios (estatus);
CREATE INDEX idx_socios_inscripcion ON socios (fecha_inscripcion);
CREATE INDEX idx_eval_fecha ON evaluaciones_fisicas (fecha);
