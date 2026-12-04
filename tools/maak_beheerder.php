<?php
// Maakt een beheerder voor het CMS. Er is bewust geen registratiepagina.
// Gebruik: php tools/maak_beheerder.php "Naam" email@voorbeeld.nl
// Lokaal in Docker: docker exec -it fpm php /var/www/html/utrechtarchief/tools/maak_beheerder.php "Naam" email@voorbeeld.nl
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../includes/db.php';

[, $naam, $email] = $argv + [null, null, null];
if (!$naam || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Gebruik: php tools/maak_beheerder.php \"Naam\" email@voorbeeld.nl\n");
    exit(1);
}

fwrite(STDOUT, 'Wachtwoord (minimaal 12 tekens): ');
shell_exec('stty -echo 2>/dev/null');
$wachtwoord = trim((string) fgets(STDIN));
shell_exec('stty echo 2>/dev/null');
fwrite(STDOUT, "\n");

if (mb_strlen($wachtwoord) < 12) {
    fwrite(STDERR, "Het wachtwoord moet minimaal 12 tekens hebben.\n");
    exit(1);
}

db('cms')->prepare('INSERT INTO beheerders (naam, email, wachtwoord_hash) VALUES (?, ?, ?)')
    ->execute([$naam, $email, password_hash($wachtwoord, PASSWORD_DEFAULT)]);
fwrite(STDOUT, "Beheerder $email is aangemaakt.\n");
