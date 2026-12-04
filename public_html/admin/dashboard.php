<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/layout.php';

$beheerder = vereis_login();
$tel = db('cms')->query(
    'SELECT (SELECT COUNT(*) FROM punten) punten, (SELECT COUNT(*) FROM punten WHERE zichtbaar = 0) verborgen,
            (SELECT COUNT(*) FROM bronnen) bronnen, (SELECT COUNT(*) FROM route) route'
)->fetch();

admin_kop('Dashboard', $beheerder);
?>
<ul class="tegels">
  <li><a href="punten.php"><strong><?= $tel['punten'] ?></strong> punten<?= $tel['verborgen'] ? ' (' . $tel['verborgen'] . ' verborgen)' : '' ?></a></li>
  <li><a href="bronnen.php"><strong><?= $tel['bronnen'] ?></strong> bronnen</a></li>
  <li><a href="route.php"><strong><?= $tel['route'] ?></strong> ijkpunten in de route</a></li>
  <li><a href="instellingen.php"><strong>⚙</strong> video en starttekst</a></li>
</ul>
<p>Wijzigingen staan direct in de database. Het digibord toont ze na herladen.</p>
<p><a class="knop knop-licht" href="../" target="_blank" rel="noopener">Bekijk de site</a></p>
<?php admin_voet();
