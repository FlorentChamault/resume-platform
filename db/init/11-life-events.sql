-- Piste "perso" du Changelog (#resume) : voyages, loisirs, moments
-- marquants (obtention d'une certification, etc.), affichés à gauche en
-- regard de la piste professionnelle (Experience + Education) à droite.
-- Icône libre (même sélecteur FA que competencies.icon) plutôt qu'un type
-- figé -> couvre voyage/loisir/certification/etc. sans enum rigide.
CREATE TABLE life_events (
  id_event INT NOT NULL AUTO_INCREMENT,
  icon VARCHAR(50) NOT NULL DEFAULT 'fa-star',
  title VARCHAR(255) NOT NULL,
  description VARCHAR(500) NULL,
  event_date DATE NOT NULL,
  PRIMARY KEY (id_event)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
