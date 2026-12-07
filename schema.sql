-- Control Financiero — versión esencial (sin marca)
-- Importa este archivo en phpMyAdmin (cPanel > phpMyAdmin > Importar) dentro de tu base de datos vacía.

CREATE TABLE IF NOT EXISTS projects (
  id VARCHAR(64) PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  cliente VARCHAR(255),
  estado VARCHAR(50) DEFAULT 'Activo',
  presupuesto DECIMAL(14,2) DEFAULT NULL,
  created_by VARCHAR(150),
  created_at DATE,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS expenses (
  id VARCHAR(64) PRIMARY KEY,
  project_id VARCHAR(64) DEFAULT NULL COMMENT 'NULL = gasto general de la empresa, no ligado a un proyecto',
  proveedor VARCHAR(255),
  categoria VARCHAR(100),
  monto DECIMAL(14,2) DEFAULT 0,
  fecha DATE,
  notas TEXT,
  created_by VARCHAR(150),
  created_at DATE,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS income (
  id VARCHAR(64) PRIMARY KEY,
  project_id VARCHAR(64),
  cliente VARCHAR(255),
  monto DECIMAL(14,2) DEFAULT 0,
  fecha DATE,
  notas TEXT,
  created_by VARCHAR(150),
  created_at DATE,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
