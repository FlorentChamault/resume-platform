-- Association many-to-many entre une expérience et les skills utilisées
-- à ce poste, pour les afficher directement sous l'expérience côté front
-- (plus parlant qu'une liste de skills globale déconnectée des postes).
CREATE TABLE experience_skills (
  id_job INT NOT NULL,
  id_skill INT NOT NULL,
  PRIMARY KEY (id_job, id_skill),
  FOREIGN KEY (id_job) REFERENCES experience(id_job) ON DELETE CASCADE,
  FOREIGN KEY (id_skill) REFERENCES skills(id_skill) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
