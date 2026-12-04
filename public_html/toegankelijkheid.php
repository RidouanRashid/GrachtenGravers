<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Toegankelijkheid en tekstversie van de film · Ontmoet de Oudegracht</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Crect width='16' height='16' fill='%23d72f19'/%3E%3C/svg%3E">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="tekstpagina">
<header class="kop">
  <p class="kop-titel">Ontmoet de Oudegracht</p>
  <a class="knop knop-licht" href="./">Terug naar de tocht</a>
</header>

<main class="tekst">
  <h1>Toegankelijkheid</h1>
  <p>Deze site is gemaakt voor iedereen: op het digibord in de tentoonstelling en thuis op computer, tablet of telefoon. Het Utrechts Archief is een overheidsinstelling en volgt de <a href="https://www.rijksoverheid.nl/toegankelijkheid">richtlijnen voor digitale toegankelijkheid</a>: WCAG 2.1 op niveau AA.</p>

  <h2>Status</h2>
  <p><strong>Voldoet gedeeltelijk.</strong> De site is ontworpen en getest op toegankelijkheid, maar nog niet onderzocht door een onafhankelijke partij. Na dat onderzoek publiceert Het Utrechts Archief de officiële verklaring in het register van <a href="https://www.toegankelijkheidsverklaring.nl">toegankelijkheidsverklaring.nl</a>.</p>

  <h2>Wat we hebben gedaan</h2>
  <ul>
    <li>Alles is te bedienen met aanraking, muis en toetsenbord. Knoppen zijn op het digibord minimaal 64 bij 64 pixels.</li>
    <li>Tekst en knoppen hebben een contrast van minimaal 4,5:1.</li>
    <li>Elke plek heeft een korte tekst voor kinderen en een uitgebreide tekst voor volwassenen.</li>
    <li>Wat je op de kaart ziet, staat ook als tekst in het paneel: welk punt, het hoeveelste en wat er te zien is.</li>
    <li>Geluiden zijn ondersteunend en uit te zetten. Er wordt geen informatie alleen met geluid gegeven.</li>
    <li>Wie in het systeem minder beweging heeft ingesteld, krijgt geen animaties en geen bewegende achtergrond.</li>
    <li>De site is in het Nederlands en het Engels.</li>
  </ul>

  <h2>Wat nog niet goed is</h2>
  <ul>
    <li>De film heeft geen audiodescriptie. Daarom staat hieronder een tekstversie.</li>
    <li>De kaart (OpenStreetMap) is niet volledig met een schermlezer te gebruiken. Alle punten zijn ook te bereiken met de knoppen Vorig punt en Volgend punt.</li>
    <li>Archieffoto's hebben een titel en bijschrift, maar geen uitgebreide beschrijving van wat er op de foto staat.</li>
    <li>De tekstversie van de film is alleen in het Nederlands.</li>
  </ul>

  <h2>Contact</h2>
  <p>Loop je ergens tegenaan? Laat het Het Utrechts Archief weten via <a href="https://hetutrechtsarchief.nl/contact">hetutrechtsarchief.nl/contact</a>.</p>
  <p class="datum">Laatst bijgewerkt: 4 december 2026</p>

  <h2 id="film">Tekstversie van de film</h2>
  <p><em>Een vaart door de Utrechtsche grachten</em>, Polygoon, 1929. Zwart-wit, zonder geluid, 3 minuten. De camera staat voor op een boot die over de Oudegracht vaart, van de Hamburgerbrug naar het stadhuis.</p>
  <dl class="scenes">
    <dt>0:00</dt><dd>Titelkaart: <q>Een vaart door de Utrechtsche grachten met de daarlangs gelegen typische ‚werven’.</q> Polygoon Film, Haarlem.</dd>
    <dt>0:05</dt><dd>De boot vaart onder de Hamburgerbrug door. Door de boog zie je in de verte de Gaardbrug.</dd>
    <dt>0:10</dt><dd>De boot nadert de Gaardbrug, een stenen brug met twee bogen. Rechts staan hoge bomen langs de werf, links huizen. Op de brug kijken mensen naar beneden.</dd>
    <dt>0:55</dt><dd>De boot vaart onder de Gaardbrug door.</dd>
    <dt>1:00</dt><dd>Tussen de Gaardbrug en de Maartensbrug: hoge huizen aan beide kanten, met aan het water de boogdeuren van de werfkelders. In de verte ligt de Maartensbrug.</dd>
    <dt>1:44</dt><dd>De boot vaart onder de Maartensbrug door, die ook twee bogen heeft.</dd>
    <dt>1:50</dt><dd>De boot vaart langs de Vismarkt. Voor de boot ligt de Kalisbrug, met een grote overkapping op de brug en een trap naar de werf.</dd>
    <dt>2:05</dt><dd>De boot vaart onder de brede Kalisbrug door: een lange, donkere doorvaart.</dd>
    <dt>2:16</dt><dd>Weer open water. Vooruit ligt de Stadhuisbrug, met een spitse boog en rechts een trap. Op de brug staan veel mensen naar de boot te kijken.</dd>
    <dt>2:36</dt><dd>De boot vaart het gewelf onder de Stadhuisbrug in. Aan het einde van de donkere doorvaart zie je licht. Hier stopt de film.</dd>
  </dl>
  <p><a class="knop" href="./">Terug naar de tocht</a></p>
</main>

<script>
  // Op het digibord: na 3 minuten zonder aanraking terug naar de tocht.
  let laatst = Date.now();
  for (const soort of ['pointerdown', 'keydown', 'scroll']) addEventListener(soort, () => { laatst = Date.now(); }, true);
  setInterval(() => { if (Date.now() - laatst > 180000) location.href = './'; }, 5000);
</script>
</body>
</html>
