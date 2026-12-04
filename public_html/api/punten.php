<?php
// Zichtbare punten met hun bronnen, op volgorde van de route.
require __DIR__ . '/../../includes/db.php';

json_antwoord(function () {
    $pdo = db('api');
    $punten = $pdo->query(
        'SELECT id, titel, tekst_kort, tekst_lang, titel_en, tekst_kort_en, tekst_lang_en, lat, lng, tijd_start, tijd_eind
         FROM punten WHERE zichtbaar = 1 ORDER BY volgorde, tijd_start'
    )->fetchAll();
    $bronnen = $pdo->query(
        'SELECT b.punt_id, b.type, b.titel, b.bestand, b.bijschrift, b.titel_en, b.bijschrift_en, b.jaar, b.archiefnummer
         FROM bronnen b JOIN punten p ON p.id = b.punt_id
         WHERE p.zichtbaar = 1 ORDER BY b.volgorde, b.id'
    )->fetchAll(PDO::FETCH_GROUP);

    foreach ($punten as &$p) {
        foreach (['lat', 'lng', 'tijd_start', 'tijd_eind'] as $k) {
            $p[$k] = (float) $p[$k];
        }
        $p['bronnen'] = $bronnen[$p['id']] ?? [];
    }
    return $punten;
});
