<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/layout.php';

$beheerder = vereis_login();
controleer_csrf();
$pdo = db('cms');
$fouten = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verwijder'])) {
        $pdo->prepare('DELETE FROM route WHERE id = ?')->execute([(int) $_POST['verwijder']]);
        melding('Het ijkpunt is verwijderd.');
        ga_naar('route.php');
    }
    $id = (int) ($_POST['id'] ?? 0);
    $d = [
        'tijd' => veld_getal('tijd', 'Tijd', 0, max_videotijd($pdo), $fouten),
        'lat' => veld_getal('lat', 'Breedtegraad', -90, 90, $fouten),
        'lng' => veld_getal('lng', 'Lengtegraad', -180, 180, $fouten),
    ];
    if (!$fouten) {
        opslaan($pdo, 'route', $d, $id);
        melding('IJkpunt op ' . tijd($d['tijd']) . ' is opgeslagen.');
        ga_naar('route.php');
    }
}

$punt = ['id' => 0];
if (isset($_GET['id'])) {
    $st = $pdo->prepare('SELECT * FROM route WHERE id = ?');
    $st->execute([(int) $_GET['id']]);
    $punt = $st->fetch() ?: ga_naar('route.php');
}
$w = $fouten ? $_POST : $punt;
$route = $pdo->query('SELECT id, tijd, lat, lng FROM route ORDER BY tijd')->fetchAll();
$video = (string) $pdo->query("SELECT waarde FROM instellingen WHERE sleutel = 'video_url'")->fetchColumn();

admin_kop('Route van de boot', $beheerder, true);
?>
<p>Een ijkpunt zegt: op seconde X vaart de boot op positie Y. Tussen twee ijkpunten rekent de site de positie zelf uit.
Zet een ijkpunt bij elke brug en in elke bocht.</p>

<form method="post" class="formulier" novalidate>
  <?= csrf_veld() ?>
  <input type="hidden" name="id" value="<?= (int) ($w['id'] ?? 0) ?>">
  <h2><?= !empty($w['id']) ? 'IJkpunt wijzigen' : 'Nieuw ijkpunt' ?></h2>
  <?php if ($fouten): ?><p class="fout-blok" role="alert">Controleer de velden met een melding.</p><?php endif ?>
  <div class="twee">
    <div>
      <?= cms_video($video) ?>
      <div class="rij">
        <label>Tijd (seconden) <?= fout($fouten, 'tijd') ?>
          <input id="tijd" name="tijd" inputmode="decimal" value="<?= e($w['tijd'] ?? '') ?>" required>
        </label>
        <button type="button" class="knop knop-licht" data-huidige-tijd="tijd">Gebruik huidige tijd</button>
        <button type="button" class="knop knop-licht" data-speel-vanaf="tijd">Speel vanaf hier</button>
      </div>
    </div>
    <div>
      <div class="cms-kaart" data-kaart data-lat="lat" data-lng="lng" data-route="<?= e(json_encode($route)) ?>"></div>
      <div class="rij">
        <label>Breedtegraad (lat) <?= fout($fouten, 'lat') ?>
          <input id="lat" name="lat" inputmode="decimal" value="<?= e($w['lat'] ?? '') ?>" required>
        </label>
        <label>Lengtegraad (lng) <?= fout($fouten, 'lng') ?>
          <input id="lng" name="lng" inputmode="decimal" value="<?= e($w['lng'] ?? '') ?>" required>
        </label>
      </div>
    </div>
  </div>
  <p><button class="knop">Opslaan</button> <?php if (!empty($w['id'])): ?><a href="route.php">Annuleren</a><?php endif ?></p>
</form>

<table class="tabel">
  <thead><tr><th>Tijd</th><th>Breedtegraad</th><th>Lengtegraad</th><th><span class="sr">Acties</span></th></tr></thead>
  <tbody>
  <?php foreach ($route as $r): ?>
    <tr>
      <td><?= tijd($r['tijd']) ?></td>
      <td><?= e($r['lat']) ?></td>
      <td><?= e($r['lng']) ?></td>
      <td class="acties">
        <a class="knop knop-licht" href="route.php?id=<?= (int) $r['id'] ?>">Wijzigen</a>
        <form method="post" data-bevestig="IJkpunt op <?= tijd($r['tijd']) ?> verwijderen?">
          <?= csrf_veld() ?>
          <button class="knop knop-rood" name="verwijder" value="<?= (int) $r['id'] ?>">Verwijderen</button>
        </form>
      </td>
    </tr>
  <?php endforeach ?>
  <?php if (!$route): ?><tr><td colspan="4">Nog geen ijkpunten.</td></tr><?php endif ?>
  </tbody>
</table>
<?php admin_voet();
