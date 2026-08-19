-- Ajouts pour le refacto front : portfolio (labs/articles) et
-- compétences/passions, tous deux gérables depuis le bo.

CREATE TABLE IF NOT EXISTS projects (
  id_project INT NOT NULL AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL,
  category VARCHAR(64) NOT NULL,
  excerpt VARCHAR(512),
  content MEDIUMTEXT,
  image VARCHAR(255),
  external_url VARCHAR(512),
  featured TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  published_at DATE,
  PRIMARY KEY (id_project),
  UNIQUE KEY slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS competencies (
  id_competency INT NOT NULL AUTO_INCREMENT,
  icon VARCHAR(64) NOT NULL,
  title VARCHAR(128) NOT NULL,
  description VARCHAR(512),
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id_competency)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
