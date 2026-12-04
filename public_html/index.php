<?php
require __DIR__ . '/../includes/db.php';

// Startbeeld: een still uit de film (media/startbeeld.jpg); zonder dat bestand de eerste archieffoto langs de route.
$startbeeld = is_file(__DIR__ . '/media/startbeeld.jpg') ? 'media/startbeeld.jpg' : '';
try {
    $pdo = db('api');
    $inst = $pdo->query('SELECT sleutel, waarde FROM instellingen')->fetchAll(PDO::FETCH_KEY_PAIR);
    $startbeeld = $startbeeld ?: ($pdo->query(
        "SELECT b.bestand FROM bronnen b JOIN punten p ON p.id = b.punt_id
         WHERE p.zichtbaar = 1 AND b.type <> 'document' ORDER BY p.volgorde, b.volgorde LIMIT 1"
    )->fetchColumn() ?: '');
} catch (PDOException $fout) {
    error_log((string) $fout);
    $inst = [];
}
?><!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Vaar mee door de Oudegracht van 1929, met bronnen uit Het Utrechts Archief.">
<title>Ontmoet de Oudegracht · Het Utrechts Archief</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Crect width='16' height='16' fill='%23d72f19'/%3E%3C/svg%3E">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-vorig" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square"/></symbol>
  <symbol id="i-volgend" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="M7 4l13 8-13 8z" fill="currentColor"/></symbol>
  <symbol id="i-pauze" viewBox="0 0 24 24"><path d="M6 4h4.5v16H6zM13.5 4H18v16h-4.5z" fill="currentColor"/></symbol>
  <symbol id="i-opnieuw" viewBox="0 0 24 24"><path d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3M4.5 4v4h4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square"/></symbol>
  <symbol id="i-sluit" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2.6"/></symbol>
  <symbol id="i-geluid" viewBox="0 0 24 24"><path d="M3 9h4l5-4v14l-5-4H3z" fill="currentColor"/><path d="M15.5 8.5a5 5 0 0 1 0 7M18.5 5.5a9 9 0 0 1 0 13" fill="none" stroke="currentColor" stroke-width="2.2"/></symbol>
  <symbol id="i-stil" viewBox="0 0 24 24"><path d="M3 9h4l5-4v14l-5-4H3z" fill="currentColor"/><path d="M15.5 9.5l5 5M20.5 9.5l-5 5" fill="none" stroke="currentColor" stroke-width="2.2"/></symbol>
</svg>

<header class="kop">
  <h1 data-t="titel">Ontmoet de Oudegracht</h1>
  <button class="knop knop-licht taal-knop" type="button" lang="en"><span class="taal-lang" data-t="andereTaal">English</span><span class="taal-kort" aria-hidden="true" data-t="andereTaalKort">EN</span></button>
  <button class="knop knop-licht" id="geluid" type="button" aria-pressed="true"><svg class="ico ico-geluid"><use href="#i-geluid"/></svg><svg class="ico ico-stil"><use href="#i-stil"/></svg><span data-t="geluid">Geluid</span></button>
  <button class="knop knop-licht" id="opnieuw" type="button"><svg class="ico"><use href="#i-opnieuw"/></svg><span data-t="opnieuw">Opnieuw</span></button>
  <div class="logo" role="img" aria-label="Het Utrechts Archief">
    <span><b>HET</b>//////////</span><span><b>UTRECHTS</b></span><span><b>ARCHIEF</b>//</span><span>///////////////</span><span>///////////////</span>
  </div>
</header>

<main class="scherm">
  <section class="film" aria-label="Film uit 1929" data-t-label="filmSectie">
    <div class="video-vlak">
      <video id="video" aria-label="Film uit 1929: een boottocht over de Oudegracht" data-t-label="filmLabel" aria-describedby="film-beschrijving" src="<?= e($inst['video_url'] ?? '') ?>" data-duur="<?= e($inst['video_duur'] ?? '') ?>"
             poster="<?= e($startbeeld) ?>" preload="auto" playsinline></video>
    </div>
    <p class="sr" id="film-beschrijving" data-t="filmBeschrijving">Zwart-witfilm zonder geluid uit 1929. Een boot vaart over de Oudegracht van de Hamburgerbrug naar het stadhuis. Een tekstversie staat op de pagina Toegankelijkheid.</p>
    <div class="bediening">
      <button class="knop knop-licht knop-terug" id="vorig" type="button"><svg class="ico"><use href="#i-vorig"/></svg><span data-t="vorig">Vorig punt</span></button>
      <button class="knop knop-speel" id="speel" type="button"><svg class="ico ico-play"><use href="#i-play"/></svg><svg class="ico ico-pauze"><use href="#i-pauze"/></svg><span>Afspelen</span></button>
      <button class="knop knop-licht knop-verder" id="volgend" type="button"><span data-t="volgend">Volgend punt</span><svg class="ico"><use href="#i-volgend"/></svg></button>
    </div>
    <div class="tijdlijn" id="tijdlijn">
      <div class="spoor" role="slider" aria-label="Tijdlijn van de film" data-t-label="tijdlijn" tabindex="0" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
        <div class="balk"><div class="voortgang"></div></div>
      </div>
      <div class="stippen"></div>
    </div>
  </section>

  <section class="kaart" id="kaart" aria-label="Kaart met de route van de boot" data-t-label="kaartLabel"></section>

  <aside class="paneel" id="paneel" aria-live="polite" data-starttekst="<?= e($inst['starttekst'] ?? '') ?>" data-starttekst-en="<?= e($inst['starttekst_en'] ?? '') ?>"></aside>
</main>

<div class="start" id="start" role="dialog" aria-modal="true" aria-labelledby="start-titel"
     style="background-image: url('<?= e($startbeeld) ?>')">
  <video class="start-film" src="<?= e(($inst['video_url'] ?? '') . '#t=20') ?>" muted loop playsinline preload="auto"
         aria-hidden="true" tabindex="-1"></video>
  <div class="logo" role="img" aria-label="Het Utrechts Archief">
    <span><b>HET</b>//////////</span><span><b>UTRECHTS</b></span><span><b>ARCHIEF</b>//</span><span>///////////////</span><span>///////////////</span>
  </div>
  <div class="start-kaart">
    <p class="tag" data-t="startTag">Expo · 900 jaar Oudegracht</p>
    <button class="knop knop-licht taal-knop taal-start" type="button" lang="en"><span data-t="andereTaal">English</span></button>
    <h2 id="start-titel" data-t="titel">Ontmoet de Oudegracht</h2>
    <p data-t="startTekst">Vaar mee door de Oudegracht van 1929. Wat zie je onderweg?</p>
    <button class="knop knop-verder" id="start-knop" type="button"><span data-t="startKnop">Tik om te varen</span><svg class="ico"><use href="#i-volgend"/></svg></button>
  </div>
  <p class="start-links"><a href="toegankelijkheid.php" data-t="toegankelijkheid">Toegankelijkheid</a> · <a href="toegankelijkheid.php#film" data-t="tekstversie">Tekstversie van de film</a></p>
</div>

<div class="popup" id="intro" role="dialog" aria-modal="true" aria-labelledby="intro-titel" hidden>
  <div class="popup-kaart">
    <div class="paneel-kop"><p class="label" data-t="introLabel">Zo werkt het</p><h2 id="intro-titel" data-t="introTitel">Vaar mee door 1929</h2></div>
    <div class="popup-body">
      <ol class="stappen">
        <li><span><strong data-t="stap1Kop">Kijk naar de film.</strong> <span data-t="stap1">Een boot vaart in 1929 over de Oudegracht, van de Hamburgerbrug naar het stadhuis.</span></span></li>
        <li><span><strong data-t="stap2Kop">Volg de boot op de kaart.</strong> <span data-t="stap2">Tik op een nummer op de kaart of de tijdlijn om erheen te varen.</span></span></li>
        <li><span><strong data-t="stap3Kop">Ontdek elke plek.</strong> <span data-t="stap3">Bij elk punt opent een kaartje met het verhaal en foto's uit het archief.</span></span></li>
      </ol>
      <p class="intro-tekstversie"><span data-t="lieverLezen">Liever lezen? Bekijk de</span> <a href="toegankelijkheid.php#film" data-t="tekstversieLink">tekstversie van de film</a>.</p>
      <button class="knop knop-verder" id="intro-knop" type="button"><span data-t="startTocht">Start de tocht</span><svg class="ico"><use href="#i-volgend"/></svg></button>
    </div>
  </div>
</div>

<div class="popup" id="popup" role="dialog" aria-modal="true" aria-labelledby="popup-titel" hidden>
  <div class="popup-kaart"></div>
</div>

<div class="lichtbak" id="lichtbak" role="dialog" aria-modal="true" aria-label="Bron uit het archief" data-t-label="bronDialoog" hidden>
  <button class="knop knop-licht sluit" type="button"><svg class="ico"><use href="#i-sluit"/></svg><span data-t="sluiten">Sluiten</span></button>
  <button class="knop knop-licht lb-pijl lb-vorige" type="button" aria-label="Vorige bron" data-t-label="vorigeBron"><svg class="ico"><use href="#i-vorig"/></svg></button>
  <button class="knop knop-licht lb-pijl lb-volgende" type="button" aria-label="Volgende bron" data-t-label="volgendeBron"><svg class="ico"><use href="#i-volgend"/></svg></button>
  <figure>
    <div class="lb-media"></div>
    <figcaption></figcaption>
  </figure>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script type="module">import { start } from './assets/js/sync.js'; start();</script>
</body>
</html>
