<?php
// Zelftest voor de servervalidatie van het CMS. Draaien: php tests/validatie.test.php
// (vraagt een includes/config.php, net als de site zelf)
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../includes/functies.php';
require __DIR__ . '/../includes/layout.php';

$geslaagd = 0;
function klopt(bool $voorwaarde, string $wat): void
{
    global $geslaagd;
    if (!$voorwaarde) {
        fwrite(STDERR, "MISLUKT: $wat\n");
        exit(1);
    }
    $geslaagd++;
}

// veld_tekst: verplicht, maximum, spaties eraf
$_POST = ['titel' => '  Gaardbrug  ', 'leeg' => '   ', 'lang' => str_repeat('a', 151)];
$f = [];
klopt(veld_tekst('titel', 'Titel', 150, $f) === 'Gaardbrug' && !$f, 'tekst wordt getrimd');
veld_tekst('leeg', 'Titel', 150, $f);
klopt(isset($f['leeg']), 'lege verplichte tekst geeft een fout');
$f = [];
veld_tekst('leeg', 'Lange tekst', 150, $f, false);
klopt(!$f, 'lege optionele tekst is goed');
veld_tekst('lang', 'Titel', 150, $f);
klopt(isset($f['lang']), 'te lange tekst geeft een fout');

// veld_getal: komma als decimaalteken, bereik, geen tekst of SQL
$_POST = ['tijd' => '57,5', 'buiten' => '500', 'sql' => "' OR 1=1 --", 'lat' => '52.0892'];
$f = [];
klopt(veld_getal('tijd', 'Tijd', 0, 182.8, $f) === 57.5 && !$f, 'komma wordt punt');
klopt(veld_getal('buiten', 'Tijd', 0, 182.8, $f) === null && isset($f['buiten']), 'tijd na het einde van de film wordt geweigerd');
klopt(veld_getal('sql', 'Tijd', 0, 182.8, $f) === null && isset($f['sql']), 'tekst in een getalveld wordt geweigerd');
klopt(veld_getal('lat', 'Breedtegraad', -90, 90, $f) === 52.0892, 'coördinaat binnen bereik');

// veld_geheel: hele getallen, optioneel leeg
$_POST = ['jaar' => '1929', 'leeg' => '', 'kommagetal' => '12.5', 'te_klein' => '-1'];
$f = [];
klopt(veld_geheel('jaar', 'Jaar', 1000, 2100, $f) === 1929, 'jaar is een heel getal');
klopt(veld_geheel('leeg', 'Jaar', 1000, 2100, $f, false) === null && !$f, 'leeg optioneel jaar is goed');
klopt(veld_geheel('kommagetal', 'Volgorde', 0, 9999, $f) === null && isset($f['kommagetal']), 'kommagetal wordt geweigerd');
klopt(veld_geheel('te_klein', 'Volgorde', 0, 9999, $f) === null && isset($f['te_klein']), 'negatieve volgorde wordt geweigerd');

// Uitvoer escapen tegen XSS
klopt(e('<script>alert(1)</script>') === '&lt;script&gt;alert(1)&lt;/script&gt;', 'html wordt geëscaped');
klopt(e('"\'') === '&quot;&#039;', 'aanhalingstekens worden geëscaped');

// Paden en tijden
klopt(media_url('uploads/a.jpg', '../') === '../uploads/a.jpg', 'eigen upload krijgt het voorvoegsel');
klopt(media_url('https://images.memorix.nl/x.jpg', '../') === 'https://images.memorix.nl/x.jpg', 'externe link blijft gelijk');
klopt(tijd(125.5) === '2:05.50' && tijd('57') === '0:57.00', 'tijd wordt m:ss.hh');

echo "validatie: $geslaagd controles geslaagd\n";
