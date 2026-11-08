-- Boîte de réception (bo > Messages) pour le formulaire de contact du
-- front. Source de vérité fiable indépendante de l'envoi mail (mail() sans
-- relais SMTP configuré ne délivre probablement rien -> voir sendEmail.php).
CREATE TABLE IF NOT EXISTS contact_messages (
  id_message INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  subject VARCHAR(255) NULL,
  message TEXT NOT NULL,
  ip VARCHAR(45) NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_message)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
