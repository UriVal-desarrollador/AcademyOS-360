-- Ejecutar en una base nueva. No elimina tablas existentes.

USE academyos;

CREATE TABLE `rol` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(40) NOT NULL UNIQUE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

CREATE TABLE `usuario` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `rol_id` INT NOT NULL,
  `correo` VARCHAR(150) NOT NULL UNIQUE,
  `clave_hash` VARCHAR(255) NOT NULL,
  `activo` BOOLEAN NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`rol_id`) REFERENCES `rol` (`id`)
) ENGINE=InnoDB;

CREATE TABLE `estudiante` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `documento` VARCHAR(30) NOT NULL UNIQUE,
  `nacimiento` DATE NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

CREATE TABLE `acudiente` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `telefono` VARCHAR(30) NOT NULL,
  `usuario_id` INT NULL UNIQUE,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB;

CREATE TABLE `estudiante_acudiente` (
  `estudiante_id` INT NOT NULL,
  `acudiente_id` INT NOT NULL,
  `parentesco` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`estudiante_id`, `acudiente_id`),
  FOREIGN KEY (`estudiante_id`) REFERENCES `estudiante` (`id`),
  FOREIGN KEY (`acudiente_id`) REFERENCES `acudiente` (`id`)
) ENGINE=InnoDB;

CREATE TABLE `personal` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(120) NOT NULL,
  `cargo` VARCHAR(40) NOT NULL,
  `usuario_id` INT NULL UNIQUE,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`)
) ENGINE=InnoDB;

CREATE TABLE `categoria` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(60) NOT NULL UNIQUE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

CREATE TABLE `matricula` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `estudiante_id` INT NOT NULL,
  `categoria_id` INT NOT NULL,
  `periodo` VARCHAR(20) NOT NULL,
  `estado` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`estudiante_id`) REFERENCES `estudiante` (`id`),
  FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`),
  UNIQUE (estudiante_id, periodo)
) ENGINE=InnoDB;

CREATE TABLE `obligacion` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `matricula_id` INT NOT NULL,
  `concepto` VARCHAR(80) NOT NULL,
  `vencimiento` DATE NOT NULL,
  `valor` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`matricula_id`) REFERENCES `matricula` (`id`),
  CHECK (valor > 0)
) ENGINE=InnoDB;

CREATE TABLE `pago` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `obligacion_id` INT NOT NULL,
  `usuario_id` INT NOT NULL,
  `fecha` DATETIME NOT NULL,
  `valor` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`obligacion_id`) REFERENCES `obligacion` (`id`),
  FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`id`),
  CHECK (valor > 0)
) ENGINE=InnoDB;

CREATE TABLE `horario` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `categoria_id` INT NOT NULL,
  `personal_id` INT NOT NULL,
  `dia` TINYINT NOT NULL,
  `inicio` TIME NOT NULL,
  `fin` TIME NOT NULL,
  `lugar` VARCHAR(120) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`id`),
  FOREIGN KEY (`personal_id`) REFERENCES `personal` (`id`),
  CHECK (dia BETWEEN 1 AND 7),
  CHECK (fin > inicio)
) ENGINE=InnoDB;

CREATE TABLE `sesion` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `horario_id` INT NOT NULL,
  `fecha` DATE NOT NULL,
  `objetivo` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`horario_id`) REFERENCES `horario` (`id`)
) ENGINE=InnoDB;

CREATE TABLE `asistencia` (
  `sesion_id` INT NOT NULL,
  `matricula_id` INT NOT NULL,
  `estado` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`sesion_id`, `matricula_id`),
  FOREIGN KEY (`sesion_id`) REFERENCES `sesion` (`id`),
  FOREIGN KEY (`matricula_id`) REFERENCES `matricula` (`id`)
) ENGINE=InnoDB;
