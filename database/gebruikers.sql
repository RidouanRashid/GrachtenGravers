-- Twee databasegebruikers (TO hoofdstuk 6). Vervang de wachtwoorden en zet dezelfde in includes/config.php.
-- Live meestal 'localhost' in plaats van '%'.
CREATE USER IF NOT EXISTS 'og_api'@'%' IDENTIFIED BY 'WIJZIG_API_WACHTWOORD';
CREATE USER IF NOT EXISTS 'og_cms'@'%' IDENTIFIED BY 'WIJZIG_CMS_WACHTWOORD';
GRANT SELECT ON oudegracht.* TO 'og_api'@'%';
GRANT SELECT, INSERT, UPDATE, DELETE ON oudegracht.* TO 'og_cms'@'%';
FLUSH PRIVILEGES;
