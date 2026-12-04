<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/layout.php';

$beheerder = vereis_login();
controleer_csrf();
$pdo = db('cms');
$fouten = [];
$types = ['foto', 'kaart', 'film', 'document'];

$alle = $pdo->query('SELECT id, titel FROM punten ORDER BY volgorde, tijd_start')->fetchAll(PDO::FETCH_KEY_PAIR);
$puntId = (int) ($_POST['punt_id'] ?? $_GET['punt'] ?? array_key_first($alle) ?? 0);
if ($alle && !isset($alle[$puntId])) {
    ga_naar('bronnen.php');
}
$terug = 'bronnen.php?punt=' . $puntId;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verwijder'])) {
        $st = $pdo->prepare('SELECT bestand FROM bronnen WHERE id = ?');
        $st->execute([(int) $_POST['verwijder']]);
        verwijder_upload($st->fetchColumn() ?: null);
        $pdo->prepare('DELETE FROM bronnen WHERE id = ?')->execute([(int) $_POST['verwijder']]);
        melding('De bron is verwijderd.');
        ga_naar($terug);
    }

    $id = (int) ($_POST['id'] ?? 0);
    $type = (string) ($_POST['type'] ?? '');
    if (!in_array($type, $types, true)) {
        $fouten['type'] = 'Kies een soort bron.';
    }
    $d = [
        'punt_id' => $puntId,
        'type' => $type,
        'titel' => veld_tekst('titel', 'Titel', 150, $fouten),
        'bijschrift' => veld_tekst('bijschrift', 'Bijschrift', 2000, $fouten, false),
        'titel_en' => veld_tekst('titel_en', 'Engelse titel', 150, $fouten, false),
        'bijschrift_en' => veld_tekst('bijschrift_en', 'Engels bijschrift', 2000, $fouten, false),
        'jaar' => veld_geheel('jaar', 'Jaar', 1000, (int) date('Y'), $fouten, false),
        'archiefnummer' => veld_tekst('archiefnummer', 'Archiefnummer', 100, $fouten, false),
        'volgorde' => veld_geheel('volgorde', 'Volgorde', 0, 9999, $fouten),
    ];

    // Bestand: een upload of een link naar een beeld in het archief.
    $link = trim((string) ($_POST['link'] ?? ''));
    if ($link !== '' && (!str_starts_with($link, 'https://') || !filter_var($link, FILTER_VALIDATE_URL) || strlen($link) > 255)) {
        $fouten['link'] = 'Gebruik een volledige link die begint met https://';
    }
    $upload = $fouten ? null : bewaar_upload($_FILES['bestand'] ?? [], $fouten);
    $nieuw = $upload ?? ($link !== '' ? $link : null);
    if ($nieuw === null && !$id) {
        $fouten['bestand'] ??= 'Kies een bestand of plak een link.';
    }

    if (!$fouten) {
        if ($nieuw !== null) {
            if ($id) {
                $st = $pdo->prepare('SELECT bestand FROM bronnen WHERE id = ?');
                $st->execute([$id]);
                verwijder_upload($st->fetchColumn() ?: null);
            }
            $d['bestand'] = $nieuw;
        }
        opslaan($pdo, 'bronnen', $d, $id);
        melding('Bron "' . $d['titel'] . '" is opgeslagen.');
        ga_naar($terug);
    }
    verwijder_upload($upload); // formulier had fouten: geen losse bestanden achterlaten
}

$bron = null;
if (isset($_GET['id'])) {
    $st = $pdo->prepare('SELECT * FROM bronnen WHERE id = ?');
    $st->execute([(int) $_GET['id']]);
    $bron = $st->fetch() ?: ga_naar($terug);
    $puntId = (int) $bron['punt_id'];
    $terug = 'bronnen.php?punt=' . $puntId;
} elseif (isset($_GET['nieuw']) || $fouten) {
    $st = $pdo->prepare('SELECT COALESCE(MAX(volgorde), 0) + 1 FROM bronnen WHERE punt_id = ?');
    $st->execute([$puntId]);
    $bron = ['id' => 0, 'type' => 'foto', 'volgorde' => $st->fetchColumn()];
}

if ($bron !== null) {
    $w = $fouten ? $_POST : $bron;
    admin_kop(!empty($w['id']) ? 'Bron wijzigen' : 'Nieuwe bron', $beheerder);
    ?>
<p><a href="<?= e($terug) ?>">← Terug naar de bronnen van <?= e($alle[$puntId]) ?></a></p>
<?php if ($fouten): ?><p class="fout-blok" role="alert">Controleer de velden met een melding.</p><?php endif ?>
<form method="post" enctype="multipart/form-data" class="formulier" novalidate>
  <?= csrf_veld() ?>
  <input type="hidden" name="id" value="<?= (int) ($w['id'] ?? 0) ?>">
  <input type="hidden" name="punt_id" value="<?= $puntId ?>">
  <div class="rij">
    <label>Soort bron <?= fout($fouten, 'type') ?>
      <select name="type">
        <?php foreach ($types as $t): ?><option <?= ($w['type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach ?>
      </select>
    </label>
    <label>Volgorde binnen het punt <?= fout($fouten, 'volgorde') ?>
      <input name="volgorde" inputmode="numeric" value="<?= e($w['volgorde'] ?? '') ?>" required>
    </label>
  </div>
  <label>Titel <?= fout($fouten, 'titel') ?>
    <input name="titel" maxlength="150" value="<?= e($w['titel'] ?? '') ?>" required>
  </label>

  <fieldset>
    <legend>Bestand</legend>
    <?php if (!empty($bron['bestand'])): ?>
      <p class="huidig">Nu: <a href="<?= e(media_url($bron['bestand'], '../')) ?>" target="_blank" rel="noopener"><?= e($bron['bestand']) ?></a>. Laat leeg om dit te houden.</p>
    <?php endif ?>
    <label>Upload (jpg, png, webp of pdf, maximaal 10 MB) <?= fout($fouten, 'bestand') ?>
      <input type="file" name="bestand" accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf">
    </label>
    <label>Of een link naar het beeld in het archief <?= fout($fouten, 'link') ?>
      <input name="link" type="url" placeholder="https://images.memorix.nl/utr/thumb/1920x1080/….jpg" value="<?= e($fouten ? ($_POST['link'] ?? '') : '') ?>">
    </label>
  </fieldset>

  <label>Bijschrift <?= fout($fouten, 'bijschrift') ?>
    <textarea name="bijschrift" rows="3"><?= e($w['bijschrift'] ?? '') ?></textarea>
  </label>
  <fieldset>
    <legend>Engels (optioneel)</legend>
    <label>Engelse titel <?= fout($fouten, 'titel_en') ?>
      <input name="titel_en" maxlength="150" lang="en" value="<?= e($w['titel_en'] ?? '') ?>">
    </label>
    <label>Engels bijschrift <?= fout($fouten, 'bijschrift_en') ?>
      <textarea name="bijschrift_en" rows="3" lang="en"><?= e($w['bijschrift_en'] ?? '') ?></textarea>
    </label>
  </fieldset>
  <div class="rij">
    <label>Jaar <?= fout($fouten, 'jaar') ?>
      <input name="jaar" inputmode="numeric" value="<?= e($w['jaar'] ?? '') ?>">
    </label>
    <label>Archiefnummer <?= fout($fouten, 'archiefnummer') ?>
      <input name="archiefnummer" maxlength="100" value="<?= e($w['archiefnummer'] ?? '') ?>">
    </label>
  </div>
  <button class="knop">Opslaan</button>
</form>
<?php
    admin_voet();
    exit;
}

$st = $pdo->prepare('SELECT * FROM bronnen WHERE punt_id = ? ORDER BY volgorde, id');
$st->execute([$puntId]);
$bronnen = $st->fetchAll();
admin_kop('Bronnen', $beheerder);
?>
<p class="intro-tekst">Bronnen zijn de foto's, kaarten en documenten uit het archief bij een punt. Kies eerst het punt, voeg dan een bestand toe of plak een link naar een beeld uit de beeldbank. De volgorde bepaalt welke foto eerst komt.</p>
<?php if (!$alle): ?>
  <p>Maak eerst een <a href="punten.php?nieuw=1">punt</a> aan.</p>
<?php else: ?>
<form method="get" class="rij kiezer">
  <label>Punt
    <select name="punt" onchange="this.form.submit()">
      <?php foreach ($alle as $id => $titel): ?><option value="<?= $id ?>" <?= $id === $puntId ? 'selected' : '' ?>><?= e($titel) ?></option><?php endforeach ?>
    </select>
  </label>
  <noscript><button class="knop knop-licht">Toon</button></noscript>
  <a class="knop" href="bronnen.php?punt=<?= $puntId ?>&amp;nieuw=1">+ Nieuwe bron</a>
</form>
<table class="tabel">
  <thead><tr><th>#</th><th>Beeld</th><th>Titel</th><th>Soort</th><th>Jaar</th><th>Archiefnummer</th><th><span class="sr">Acties</span></th></tr></thead>
  <tbody>
  <?php foreach ($bronnen as $b): ?>
    <tr>
      <td><?= (int) $b['volgorde'] ?></td>
      <td><?php if (preg_match('/\.pdf$/i', $b['bestand'])): ?>PDF<?php else: ?><img class="mini" src="<?= e(media_url(str_replace('/1920x1080/', '/640x480/', $b['bestand']), '../')) ?>" alt=""><?php endif ?></td>
      <td><?= e($b['titel']) ?></td>
      <td><?= e($b['type']) ?></td>
      <td><?= e($b['jaar'] ?? '') ?></td>
      <td><?= e($b['archiefnummer'] ?? '') ?></td>
      <td class="acties">
        <a class="knop knop-licht" href="bronnen.php?id=<?= (int) $b['id'] ?>">Wijzigen</a>
        <form method="post" data-bevestig="Bron &quot;<?= e($b['titel']) ?>&quot; verwijderen?">
          <?= csrf_veld() ?>
          <input type="hidden" name="punt_id" value="<?= $puntId ?>">
          <button class="knop knop-rood" name="verwijder" value="<?= (int) $b['id'] ?>">Verwijderen</button>
        </form>
      </td>
    </tr>
  <?php endforeach ?>
  <?php if (!$bronnen): ?><tr><td colspan="7">Dit punt heeft nog geen bronnen.</td></tr><?php endif ?>
  </tbody>
</table>
<?php endif ?>
<?php admin_voet();
