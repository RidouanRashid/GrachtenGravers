<?php
// Kopieer naar includes/config.php en vul de gegevens in. config.php staat niet in git.
// Deze map staat op de live server buiten public_html.
return [
    'db_host' => 'localhost',          // lokaal in de Docker amp-stack: 'mysql_db'
    'db_naam' => 'oudegracht',
    // Twee gebruikers: de API mag alleen lezen, het CMS ook schrijven. Zie database/gebruikers.sql.
    'db_api' => ['gebruiker' => 'og_api', 'wachtwoord' => 'WIJZIG_API_WACHTWOORD'],
    'db_cms' => ['gebruiker' => 'og_cms', 'wachtwoord' => 'WIJZIG_CMS_WACHTWOORD'],
    // Live: false, zodat PHP- en MySQL-fouten niet in beeld komen.
    'debug' => false,
];
