<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/layout.php';

$beheerder = vereis_login();
controleer_csrf();
$pdo = db('cms');
$fouten = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verwijder'])) {
        $id = (int) $_POST['verwijder'];
        // De bronnen gaan mee via ON DELETE CASCADE; hun geüploade bestanden ruimen we hier op.
        $st = $pdo->prepare('SELECT bestand FROM bronnen WHERE punt_id = ?');
        $st->execute([$id]);
        array_map('verwijder_upload', $st->fetchAll(PDO::FETCH_COLUMN));
        $pdo->prepare('DELETE FROM punten WHERE id = ?')->execute([$id]);
        melding('Het punt en zijn bronnen zijn verwijderd.');
        ga_naar('punten.php');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $maxTijd = max_videotijd($pdo);
    $d = [
        'titel' => veld_tekst('titel', 'Titel', 150, $fouten),
        'tekst_kort' => veld_tekst('tekst_kort', 'Korte tekst', 2000, $fouten),
        'tekst_lang' => veld_tekst('tekst_lang', 'Lange tekst', 10000, $fouten, false),
        'titel_en' => veld_tekst('titel_en', 'Engelse titel', 150, $fouten, false),
        'tekst_kort_en' => veld_tekst('tekst_kort_en', 'Engelse korte tekst', 2000, $fouten, false),
        'tekst_lang_en' => veld_tekst('tekst_lang_en', 'Engelse lange tekst', 10000, $fouten, false),
        'lat' => veld_getal('lat', 'Breedtegraad', -90, 90, $fouten),
        'lng' => veld_getal('lng', 'Lengtegraad', -180, 180, $fouten),
        'tijd_start' => veld_getal('tijd_start', 'Starttijd', 0, $maxTijd, $fouten),
        'tijd_eind' => veld_getal('tijd_eind', 'Eindtijd', 0, $maxTijd, $fouten),
        'volgorde' => veld_geheel('volgorde', 'Volgorde', 0, 9999, $fouten),
        'zichtbaar' => isset($_POST['zichtbaar']) ? 1 : 0,
        'beheerder_id' => $beheerder['id'],
    ];
    if (!isset($fouten['tijd_start']) && !isset($fouten['tijd_eind']) && $d['tijd_eind'] <= $d['tijd_start']) {
        $fouten['tijd_eind'] = 'De eindtijd moet na de starttijd liggen.';
    }
    if (!$fouten) {
        opslaan($pdo, 'punten', $d, $id);
        melding('Punt "' . $d['titel'] . '" is opgeslagen.');
        ga_naar('punten.php');
    }
}

$punt = null;
if (isset($_GET['id'])) {
    $st = $pdo->prepare('SELECT * FROM punten WHERE id = ?');
    $st->execute([(int) $_GET['id']]);
    $punt = $st->fetch() ?: ga_naar('punten.php');
} elseif (isset($_GET['nieuw']) || $fouten) {
    $punt = ['id' => 0, 'zichtbaar' => 1, 'volgorde' => (int) $pdo->query('SELECT COALESCE(MAX(volgorde), 0) + 1 FROM punten')->fetchColumn()];
}

if ($punt !== null) {
    $w = $fouten ? $_POST + ['zichtbaar' => 0] : $punt;
    $video = (string) $pdo->query("SELECT waarde FROM instellingen WHERE sleutel = 'video_url'")->fetchColumn();
    $route = $pdo->query('SELECT lat, lng FROM route ORDER BY tijd')->fetchAll();
    admin_kop(!empty($w['id']) ? 'Punt wijzigen' : 'Nieuw punt', $beheerder, true);
    ?>
<p><a href="punten.php">← Terug naar alle punten</a></p>
<?php if ($fouten): ?><p class="fout-blok" role="alert">Controleer de velden met een melding.</p><?php endif ?>
<form method="post" class="formulier" novalidate>
  <?= csrf_veld() ?>
  <input type="hidden" name="id" value="<?= (int) ($w['id'] ?? 0) ?>">
  <label>Titel <?= fout($fouten, 'titel') ?>
    <input name="titel" maxlength="150" value="<?= e($w['titel'] ?? '') ?>" required>
  </label>
  <label>Korte tekst, voor kinderen <?= fout($fouten, 'tekst_kort') ?>
    <textarea name="tekst_kort" rows="3" required><?= e($w['tekst_kort'] ?? '') ?></textarea>
  </label>
  <label>Lange tekst, voor volwassenen (Lees meer) <?= fout($fouten, 'tekst_lang') ?>
    <textarea name="tekst_lang" rows="6"><?= e($w['tekst_lang'] ?? '') ?></textarea>
  </label>

  <fieldset>
    <legend>Engels (optioneel)</legend>
    <p class="uitleg">Leeg gelaten? Dan ziet een Engelstalige bezoeker de Nederlandse tekst.</p>
    <label>Engelse titel <?= fout($fouten, 'titel_en') ?>
      <input name="titel_en" maxlength="150" lang="en" value="<?= e($w['titel_en'] ?? '') ?>">
    </label>
    <label>Engelse korte tekst <?= fout($fouten, 'tekst_kort_en') ?>
      <textarea name="tekst_kort_en" rows="3" lang="en"><?= e($w['tekst_kort_en'] ?? '') ?></textarea>
    </label>
    <label>Engelse lange tekst <?= fout($fouten, 'tekst_lang_en') ?>
      <textarea name="tekst_lang_en" rows="5" lang="en"><?= e($w['tekst_lang_en'] ?? '') ?></textarea>
    </label>
  </fieldset>

  <fieldset>
    <legend>Moment in de video</legend>
    <?= cms_video($video) ?>
    <div class="rij">
      <label>Starttijd (seconden) <?= fout($fouten, 'tijd_start') ?>
        <input id="tijd_start" name="tijd_start" inputmode="decimal" value="<?= e($w['tijd_start'] ?? '') ?>" required>
      </label>
      <button type="button" class="knop knop-licht" data-huidige-tijd="tijd_start">Gebruik huidige tijd</button>
      <button type="button" class="knop knop-licht" data-speel-vanaf="tijd_start">Speel vanaf hier</button>
      <label>Eindtijd (seconden) <?= fout($fouten, 'tijd_eind') ?>
        <input id="tijd_eind" name="tijd_eind" inputmode="decimal" value="<?= e($w['tijd_eind'] ?? '') ?>" required>
      </label>
      <button type="button" class="knop knop-licht" data-huidige-tijd="tijd_eind">Gebruik huidige tijd</button>
      <button type="button" class="knop knop-licht" data-speel-vanaf="tijd_eind">Speel vanaf hier</button>
    </div>
  </fieldset>

  <fieldset>
    <legend>Plek op de kaart: klik op de kaart</legend>
    <div class="cms-kaart" data-kaart data-lat="lat" data-lng="lng" data-route="<?= e(json_encode($route)) ?>"></div>
    <div class="rij">
      <label>Breedtegraad (lat) <?= fout($fouten, 'lat') ?>
        <input id="lat" name="lat" inputmode="decimal" value="<?= e($w['lat'] ?? '') ?>" required>
      </label>
      <label>Lengtegraad (lng) <?= fout($fouten, 'lng') ?>
        <input id="lng" name="lng" inputmode="decimal" value="<?= e($w['lng'] ?? '') ?>" required>
      </label>
    </div>
  </fieldset>

  <div class="rij">
    <label>Volgorde langs de route <?= fout($fouten, 'volgorde') ?>
      <input name="volgorde" inputmode="numeric" value="<?= e($w['volgorde'] ?? '') ?>" required>
    </label>
    <label class="vinkje"><input type="checkbox" name="zichtbaar" value="1" <?= !empty($w['zichtbaar']) ? 'checked' : '' ?>> Tonen op het digibord</label>
  </div>
  <button class="knop">Opslaan</button>
</form>
<?php
    admin_voet();
    exit;
}

$punten = $pdo->query(
    'SELECT p.id, p.titel, p.tijd_start, p.tijd_eind, p.zichtbaar, p.volgorde, COUNT(b.id) bronnen
     FROM punten p LEFT JOIN bronnen b ON b.punt_id = p.id GROUP BY p.id ORDER BY p.volgorde, p.tijd_start'
)->fetchAll();
admin_kop('Punten', $beheerder);
?>
<p class="intro-tekst">Een punt is een plek langs de gracht, zoals een brug of een café. Komt de boot in de film bij een punt, dan toont de site de tekst en de foto's van dat punt. Met <strong>Zichtbaar</strong> zet je een punt aan of uit zonder het te verwijderen.</p>
<p><a class="knop" href="punten.php?nieuw=1">+ Nieuw punt</a></p>
<table class="tabel">
  <thead><tr><th>#</th><th>Titel</th><th>Start</th><th>Eind</th><th>Zichtbaar</th><th>Bronnen</th><th><span class="sr">Acties</span></th></tr></thead>
  <tbody>
  <?php foreach ($punten as $p): ?>
    <tr>
      <td><?= (int) $p['volgorde'] ?></td>
      <td><?= e($p['titel']) ?></td>
      <td><?= tijd($p['tijd_start']) ?></td>
      <td><?= tijd($p['tijd_eind']) ?></td>
      <td><?= $p['zichtbaar'] ? 'Ja' : 'Nee' ?></td>
      <td><a href="bronnen.php?punt=<?= (int) $p['id'] ?>"><?= (int) $p['bronnen'] ?></a></td>
      <td class="acties">
        <a class="knop knop-licht" href="punten.php?id=<?= (int) $p['id'] ?>">Wijzigen</a>
        <form method="post" data-bevestig="Punt &quot;<?= e($p['titel']) ?>&quot; en al zijn bronnen verwijderen?">
          <?= csrf_veld() ?>
          <button class="knop knop-rood" name="verwijder" value="<?= (int) $p['id'] ?>">Verwijderen</button>
        </form>
      </td>
    </tr>
  <?php endforeach ?>
  <?php if (!$punten): ?><tr><td colspan="7">Nog geen punten.</td></tr><?php endif ?>
  </tbody>
</table>
<?php admin_voet();
