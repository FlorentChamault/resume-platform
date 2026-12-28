-- CV au format PDF, indépendants du site public. Une ligne sans candidature :
-- le CV de base. Les autres : un CV ciblé par candidature, supprimé avec elle.
-- content : JSON, voir functions/cv_document.func.php.
CREATE TABLE IF NOT EXISTS cv_documents (
  id_document INT NOT NULL AUTO_INCREMENT,
  id_posting INT NULL,
  content MEDIUMTEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id_document),
  UNIQUE KEY uniq_posting (id_posting),
  FOREIGN KEY (id_posting) REFERENCES job_postings (id_posting) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
