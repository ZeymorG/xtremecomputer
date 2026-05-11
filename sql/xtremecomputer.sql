-- ============================================
--  XTREME COMPUTER — Base de Datos
--  Motor: MySQL / MariaDB (XAMPP)
--  Importar desde: phpMyAdmin > Importar
-- ============================================

-- 1. Crear y seleccionar la base de datos
CREATE DATABASE IF NOT EXISTS xtremecomputer
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE xtremecomputer;

-- 2. Tabla de mensajes del formulario de contacto
CREATE TABLE IF NOT EXISTS clientes (
  cli_id            INT(11)      NOT NULL AUTO_INCREMENT,
  cli_nombre        VARCHAR(100) NOT NULL,
  cli_correo        VARCHAR(150) NOT NULL,
  cli_telefono      VARCHAR(20)      NULL,
  cli_servicio      VARCHAR(80)      NULL,
  cli_mensaje       TEXT         NOT NULL,
  cli_fecha_envio   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (cli_id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

