-- Job Board (bo > Job Board) : suivi des candidatures, matching par
-- mots-clés sur les compétences, génération de CV ciblé par annonce.
CREATE TABLE IF NOT EXISTS job_postings (
  id_posting INT NOT NULL AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  company VARCHAR(255) NOT NULL,
  url VARCHAR(1024) NULL,
  source VARCHAR(64) NULL,
  location VARCHAR(255) NULL,
  description MEDIUMTEXT NULL,
  status ENUM('to_apply','applied','interviewing','offer','rejected','withdrawn') NOT NULL DEFAULT 'to_apply',
  cv_profile_id INT NULL,
  notes MEDIUMTEXT NULL,
  found_at DATE NULL,
  applied_at DATE NULL,
  deadline DATE NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_posting),
  FOREIGN KEY (cv_profile_id) REFERENCES cv_profiles(id_profile) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Un profil CV généré pour une candidature doit rester exportable via
-- ?profile=slug (resolve_cv_profile() exige enabled=1) mais ne doit pas
-- polluer le sélecteur public du front -> colonne dédiée plutôt que de
-- réutiliser enabled (qui casserait l'export PDF si mis à 0).
ALTER TABLE cv_profiles ADD COLUMN show_in_switcher TINYINT(1) NOT NULL DEFAULT 1 AFTER enabled;
