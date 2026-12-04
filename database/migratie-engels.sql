-- Voor een database die al draait: kolommen voor de Engelse teksten (4 december 2026).
-- Daarna database/engels.sql importeren voor de vertalingen.
ALTER TABLE punten
  ADD COLUMN titel_en VARCHAR(150) NULL AFTER tekst_lang,
  ADD COLUMN tekst_kort_en TEXT NULL AFTER titel_en,
  ADD COLUMN tekst_lang_en TEXT NULL AFTER tekst_kort_en;
ALTER TABLE bronnen
  ADD COLUMN titel_en VARCHAR(150) NULL AFTER bijschrift,
  ADD COLUMN bijschrift_en TEXT NULL AFTER titel_en;
