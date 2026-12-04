-- Ontmoet de Oudegracht: tabellen volgens TO hoofdstuk 4.
SET NAMES utf8mb4;

CREATE TABLE beheerders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  naam VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  wachtwoord_hash VARCHAR(255) NOT NULL,
  aangemaakt_op DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  -- Extra ten opzichte van hoofdstuk 4: nodig voor de blokkade na 5 mislukte pogingen (hoofdstuk 6).
  mislukte_pogingen TINYINT UNSIGNED NOT NULL DEFAULT 0,
  geblokkeerd_tot DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE punten (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titel VARCHAR(150) NOT NULL,
  tekst_kort TEXT NOT NULL,
  tekst_lang TEXT NOT NULL,
  -- Engelse versie (optioneel); leeg = de site toont het Nederlands
  titel_en VARCHAR(150) NULL,
  tekst_kort_en TEXT NULL,
  tekst_lang_en TEXT NULL,
  lat DECIMAL(9,6) NOT NULL,
  lng DECIMAL(9,6) NOT NULL,
  tijd_start DECIMAL(7,2) NOT NULL,
  tijd_eind DECIMAL(7,2) NOT NULL,
  volgorde INT NOT NULL DEFAULT 0,
  zichtbaar TINYINT(1) NOT NULL DEFAULT 1,
  beheerder_id INT NULL,
  CONSTRAINT fk_punten_beheerder FOREIGN KEY (beheerder_id) REFERENCES beheerders(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bronnen (
  id INT AUTO_INCREMENT PRIMARY KEY,
  punt_id INT NOT NULL,
  type ENUM('foto','kaart','film','document') NOT NULL DEFAULT 'foto',
  titel VARCHAR(150) NOT NULL,
  bestand VARCHAR(255) NOT NULL,
  bijschrift TEXT NULL,
  titel_en VARCHAR(150) NULL,
  bijschrift_en TEXT NULL,
  jaar SMALLINT NULL,
  archiefnummer VARCHAR(100) NULL,
  volgorde INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_bronnen_punt FOREIGN KEY (punt_id) REFERENCES punten(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE route (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tijd DECIMAL(7,2) NOT NULL,
  lat DECIMAL(9,6) NOT NULL,
  lng DECIMAL(9,6) NOT NULL,
  INDEX idx_route_tijd (tijd)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE instellingen (
  sleutel VARCHAR(50) PRIMARY KEY,
  waarde TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
