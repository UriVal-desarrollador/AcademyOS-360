-- AcademyOS 360 | MySQL 8.0.16 o superior
CREATE DATABASE IF NOT EXISTS academyos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE academyos;
SELECT VERSION() AS version_mysql, DATABASE() AS base_datos;
