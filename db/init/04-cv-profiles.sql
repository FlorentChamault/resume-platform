CREATE TABLE IF NOT EXISTS cv_profiles (
  id_profile INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  enabled TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id_profile),
  UNIQUE KEY slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS profile_items (
  id_item INT NOT NULL AUTO_INCREMENT,
  profile_id INT NOT NULL,
  item_type ENUM('experience','education','skill','project') NOT NULL,
  item_id INT NOT NULL,
  PRIMARY KEY (id_item),
  UNIQUE KEY uniq_assoc (profile_id, item_type, item_id),
  CONSTRAINT profile_items_ibfk_1 FOREIGN KEY (profile_id) REFERENCES cv_profiles (id_profile) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
