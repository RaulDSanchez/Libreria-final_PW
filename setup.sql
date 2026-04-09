-- ═══════════════════════════════════════════════════════════
-- LIBRERÍA ONLINE — setup.sql
-- ═══════════════════════════════════════════════════════════

-- 1. Seleccionar la base de datos
USE dblibreria;

-- 2. Crear tabla de contacto
CREATE TABLE IF NOT EXISTS `contacto` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `fecha`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `correo`      VARCHAR(100) NOT NULL,
  `nombre`      VARCHAR(80)  NOT NULL,
  `asunto`      VARCHAR(120) NOT NULL,
  `comentario`  TEXT         NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Verificar que las tablas existen
SHOW TABLES;
