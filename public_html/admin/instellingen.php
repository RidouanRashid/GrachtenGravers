<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/layout.php';

$beheerder = vereis_login();
controleer_csrf();
$pdo = db('cms');
$fouten = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $video = veld_tekst('video_url', 'Video', 255, $fouten);
    // Een pad binnen de site (bijv. media/film-1929.mp4) of een https-link.
    $geldig = preg_match('#^(https://[^\s"\'<>]+|[a-z0-9_\-]+(/[a-z0-9_\-.]+)*\.(mp4|webm))$#i', $video) && !str_contains($video, '..');
    if (!isset($fouten['video_url']) && !$geldig) {
        $fouten['video_url'] = 'Gebruik een pad zoals media/film.mp4 of een link die begint met https://';
    }
    $waarden = [
        'video_url' => $video,
        'video_duur' => veld_getal('video_duur', 'Lengte van de video', 0, 99999.99, $fouten),
        'starttekst' => veld_tekst('starttekst', 'Starttekst', 2000, $fouten),
        'starttekst_en' => veld_tekst('starttekst_en', 'Engelse starttekst', 2000, $fouten, false),
    ];
    if (!$fouten) {
        $st = $pdo->prepare('INSERT INTO instellingen (sleutel, waarde) VALUES (?, ?) ON DUPLICATE KEY UPDATE waarde = VALUES(waarde)');
        foreach ($waarden as $sleutel => $waarde) {
            $st->execute([$sleutel, (string) $waarde]);
        }
        melding('De instellingen zijn opgeslagen.');
        ga_naar('instellingen.php');
    }
}

$w = $fouten ? $_POST : $pdo->query('SELECT sleutel, waarde FROM instellingen')->fetchAll(PDO::FETCH_KEY_PAIR);
admin_kop('Instellingen', $beheerder);
?>
<p class="intro-tekst">Hier staan de film en de welkomsttekst. Na een nieuwe film: vul de lengte in en loop de tijden van de punten en de route na.</p>
<?php if ($fouten): ?><p class="fout-blok" role="alert">Controleer de velden met een melding.</p><?php endif ?>
<form method="post" class="formulier" novalidate>
  <?= csrf_veld() ?>
  <fieldset>
    <legend>Video</legend>
    <?php if (!empty($w['video_url']) && !$fouten): ?><?= cms_video($w['video_url']) ?><?php endif ?>
    <label>Pad of link naar de video (mp4) <?= fout($fouten, 'video_url') ?>
      <input name="video_url" value="<?= e($w['video_url'] ?? '') ?>" required>
    </label>
    <p class="uitleg">Zet een groot videobestand via FTP in de map <code>public_html/media</code> en vul hier het pad in, bijvoorbeeld <code>media/oudegracht-1929.mp4</code>.</p>
    <div class="rij">
      <label>Lengte in seconden <?= fout($fouten, 'video_duur') ?>
        <input id="video_duur" name="video_duur" inputmode="decimal" value="<?= e($w['video_duur'] ?? '') ?>" required>
      </label>
      <button type="button" class="knop knop-licht" data-video-duur="video_duur">Lees lengte uit de video</button>
    </div>
    <p class="uitleg">Tijden van punten en route kunnen niet langer zijn dan deze lengte.</p>
  </fieldset>
  <label>Starttekst in het infopaneel <?= fout($fouten, 'starttekst') ?>
    <textarea name="starttekst" rows="5" required><?= e($w['starttekst'] ?? '') ?></textarea>
  </label>
  <label>Engelse starttekst (optioneel) <?= fout($fouten, 'starttekst_en') ?>
    <textarea name="starttekst_en" rows="5" lang="en"><?= e($w['starttekst_en'] ?? '') ?></textarea>
  </label>
  <button class="knop">Opslaan</button>
</form>
<?php admin_voet();
