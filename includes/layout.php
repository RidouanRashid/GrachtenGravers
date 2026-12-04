<?php
/** Kop en menu van het CMS. */
function admin_kop(string $titel, ?array $beheerder = null, bool $kaart = false): void
{
    $pagina = basename($_SERVER['SCRIPT_NAME']);
    $menu = ['dashboard.php' => 'Dashboard', 'punten.php' => 'Punten', 'bronnen.php' => 'Bronnen', 'route.php' => 'Route', 'instellingen.php' => 'Instellingen', 'beheerders.php' => 'Beheerders'];
    ?>
<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($titel) ?> · CMS Ontmoet de Oudegracht</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Crect width='16' height='16' fill='%23247065'/%3E%3C/svg%3E">
<?php if ($kaart): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<?php endif ?>
<link rel="stylesheet" href="../assets/css/admin.css">
<script src="../assets/js/admin.js" defer></script>
</head>
<body>
<?php if ($beheerder): ?>
<nav class="menu" aria-label="CMS-menu">
  <p class="merk">Ontmoet de<br>Oudegracht <span>CMS</span></p>
  <ul>
    <?php foreach ($menu as $bestand => $naam): ?>
    <li><a href="<?= $bestand ?>"<?= $pagina === $bestand ? ' aria-current="page"' : '' ?>><?= $naam ?></a></li>
    <?php endforeach ?>
  </ul>
  <form method="post" action="uitloggen.php">
    <?= csrf_veld() ?>
    <button class="knop knop-licht">Uitloggen</button>
  </form>
  <p class="wie">Ingelogd als <?= e($beheerder['naam']) ?></p>
</nav>
<?php endif ?>
<main class="inhoud">
<h1><?= e($titel) ?></h1>
<?php if (!empty($_SESSION['melding'])): ?>
<p class="melding" role="status"><?= e($_SESSION['melding']) ?></p>
<?php unset($_SESSION['melding']); endif ?>
<?php
}

function admin_voet(): void
{
    echo "</main>\n</body>\n</html>\n";
}

/** 125.5 -> 2:05.50 */
function tijd(float|string $s): string
{
    return sprintf('%d:%05.2f', intdiv((int) $s, 60), fmod((float) $s, 60));
}

/** Videospeler met de knoppen 'Gebruik huidige tijd' eronder. */
function cms_video(string $videoUrl): string
{
    return '<video id="cms-video" src="' . e(media_url($videoUrl, '../')) . '" controls preload="metadata"></video>';
}

/** Foutmelding onder een formulierveld. */
function fout(array $fouten, string $veld): string
{
    return isset($fouten[$veld]) ? '<span class="fout" id="fout-' . $veld . '">' . e($fouten[$veld]) . '</span>' : '';
}
