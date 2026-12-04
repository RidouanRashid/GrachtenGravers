# Testrapport – Ontmoet de Oudegracht

Versie: 4 december 2026 (bijgewerkt na de vragen en antwoorden van HUA) · Testcases uit het Technisch Ontwerp, hoofdstuk 9, plus de functies die daarna zijn toegevoegd.

## Testomgeving

- Lokaal: Docker amp-stack, Apache met `.htaccess`, PHP 8.4, MySQL 9
- Browser: Chromium, op 1920×1080 (digibord), 1024×768 (iPad liggend), 768×1024 (iPad staand) en 375×812 (smartphone)
- Film: `oudegracht-film.mp4`, 182,8 s, H.264
- Methode:
  - **B**: in de browser bediend, met screenshot gecontroleerd
  - **S**: in de browser met een script (klikken, aanraken of toetsen nagebootst, uitkomst uitgelezen)
  - **C**: verzoeken met curl naar de server
  - **A**: automatische zelftest

## Testcases uit het Technisch Ontwerp

| Nr | Onderdeel | Verwacht resultaat | Methode | Uitkomst |
|---|---|---|---|---|
| T01 | Synchronisatie | De boot op de kaart beweegt mee met de video | B | ✔ Op 44 s staat de boot vlak voor de Gaardbrug, op 128 s onder de Kalisbrug. Dat klopt met het beeld in de film. |
| T02 | Punt actief | Punt licht op, paneel toont tekst en bronnen | B | ✔ Marker en tijdlijnstip worden rood en het paneel toont het punt. Daarnaast opent de popup bij aankomst. |
| T03 | Punt verlaten | Punt dooft, paneel toont het volgende punt | S, A | ✔ `actiefPunt` getest op de grenzen: begintijd telt mee, eindtijd niet. |
| T04 | Vooruit varen | Tik op een later punt, video springt naar `tijd_start` | S | ✔ Marker 5 → 96,05 s (Maartensbrug) |
| T05 | Achteruit varen | Tik op een eerder punt, video springt terug | S | ✔ Stip 1 → 3,05 s |
| T06 | Tijdlijn | Slepen verplaatst video en boot samen | S | ✔ Aanraking op 80% van de tijdlijn → video op 80%, boot mee. Stilstaand slepen geeft geen popup. |
| T07 | Leesniveau | Lees meer toont de lange tekst | B | ✔ Paneel klapt open. In de popup staat de lange tekst meteen. |
| T08 | Bron openen | Foto groot met bijschrift en jaar | B | ✔ Lichtbak met bijschrift, archiefnummer en teller (2 van 3). Het jaar is in de data nog leeg. |
| T09 | Ruststand | Na 3 minuten terug naar het startscherm | S | ✔ Klok 4 minuten vooruitgezet: startscherm open, video op 0, popup en lichtbak dicht, geluid weer aan. |
| T10 | CMS inloggen | Dashboard opent | C | ✔ Juist wachtwoord → doorgestuurd naar het dashboard. |
| T11 | CMS blokkade | 5× fout wachtwoord → 15 minuten geblokkeerd | C | ✔ Na de 5e poging "15 minuten geblokkeerd". Ook het juiste wachtwoord wordt dan geweigerd. |
| T12 | Punt toevoegen | Nieuw punt verschijnt op de publieke kaart | C | ✔ Punt via het CMS opgeslagen en zichtbaar in `api/punten.php`. Daarna weer verwijderd. |
| T13 | Upload | `.php`-bestand wordt geweigerd | C | ✔ `.php` en een PHP-bestand met de naam `.jpg` geweigerd, een echte png geaccepteerd. Een PHP-bestand in `uploads/` geeft 403. |
| T14 | SQL-injectie | `' OR 1=1 --` opgeslagen als tekst | C, A | ✔ Als titel letterlijk opgeslagen. In een getalveld geweigerd. |
| T15 | XSS | `<script>` als titel wordt platte tekst | C, A | ✔ In CMS en site geëscaped (`&lt;script&gt;`). |
| T16 | Touchdoelen | Elke knop minimaal 64×64 px | S | ◐ In de CSS en gemeten op 1920×1080 zijn alle knoppen 64 px of groter. Op mobiel zijn de knoppen in de kop 52 px. **Nog nameten op het echte digibord.** |

## Toegevoegde functies

| Functie | Methode | Uitkomst |
|---|---|---|
| Uitleg "Zo werkt het" na het startscherm | S, B | ✔ Focus op "Start de tocht". Achtergrond is `inert` zolang de uitleg open is. |
| Popup bij aankomst op een punt | S, B | ✔ Bij varen en bij tikken; ook als je op het punt tikt waar je al bent. "Verder varen" laat de film doorlopen. Escape sluit eerst de lichtbak, dan de popup. |
| Slotkaart aan het einde | S | ✔ "Einde van de tocht" met "Nog een keer varen". Na herstart volgt het paneel weer de film. |
| Afgelegde route rood op de kaart | S | ✔ Tweede lijn op de kaart, groeit mee met de boot |
| Geluid aan/uit | S | ✔ `muted` en `aria-pressed` wisselen. Na de ruststand staat het geluid weer aan. |
| Bladeren in de lichtbak | S | ✔ Pijlknoppen (rond van 1 naar 3), pijltjestoetsen en vegen. Vegen sluit de lichtbak niet. |
| Zoomen op foto's | S | ✔ Tik = 2× op de plek waar je tikt, nog een tik = terug, slepen verschuift, knijpen = 2×, toetsen + en −, scrollwiel. |
| Zoomen op de kaart | B | ✔ Knoppen + en − en knijpen (rond het midden) |
| Sneltoetsen | S | ✔ Spatie, ← →, m. Niet actief als een laag open is. |
| Foutmelding als de film niet laadt | S | ✔ Melding met `role="alert"`; kaart en popups blijven werken. |
| Kaarttegels | B | ✔ Na de fix van `Referrer-Policy` laden alle tegels (eerder 403 van OpenStreetMap). |
| CMS: beheerders | C | ✔ 9 gevallen: kort wachtwoord, ongelijk, ongeldig e-mailadres, dubbel e-mailadres, XSS in de naam, aanmaken, inloggen met het nieuwe account, jezelf verwijderen (geweigerd), een ander verwijderen |
| CMS: eigen wachtwoord wijzigen | C | ✔ Fout huidig wachtwoord, te kort en ongelijk worden geweigerd. Na wijzigen werkt het oude wachtwoord niet meer en het nieuwe wel. |
| CMS: "Speel vanaf hier", uitleg per pagina | C | ✔ Aanwezig op punten, route, bronnen, instellingen en beheerders |

## Wensen uit de vragen en antwoorden van HUA

| Functie | Methode | Uitkomst |
|---|---|---|
| Geluiden (geen muziek) | S | ✔ Aantal geluidsbronnen geteld: een tikje bij knoppen (1), water en motor bij afspelen (3 oscillatoren + ruis), een bel met twee slagen bij aankomst (6). Bij geluid uit worden er geen nieuwe gemaakt. Het geluidsspoor van de film is stil (−90 dB, gemeten met ffmpeg). **Niet beluisterd op het digibord.** |
| Startscherm trekt van een afstand | S, B | ✔ De film speelt zonder geluid achter de startkaart en stopt bij de start. Na de ruststand speelt hij weer. |
| Taal NL/EN | S | ✔ Startscherm, uitleg, popup, lichtbak, bediening, aria-labels, `lang` en de paginatitel wisselen mee. Open popup en lichtbak worden opnieuw getekend. Na de ruststand terug naar de standaardtaal. Op mobiel 3 knoppen van 52 px, zonder horizontaal scrollen. |
| Engelse teksten in het CMS | C | ✔ Engelse titel van een punt opgeslagen, zichtbaar in de API en weer teruggezet. Velden staan ook bij bronnen en instellingen. |
| Toegankelijkheidspagina | B | ✔ Verklaring en tekstversie van de film; bereikbaar vanaf het startscherm en de uitleg. |

## Responsiviteit

| Scherm | Uitkomst |
|---|---|
| 1920×1080 digibord | ✔ Video links, kaart en paneel rechts, alles zonder scrollen |
| 1024×768 iPad liggend | ✔ Zelfde indeling, alles in beeld (eerder viel de kaart onder de vouw) |
| 768×1024 iPad staand | ✔ Video boven, kaart en paneel eronder |
| 375×812 smartphone | ✔ Alles onder elkaar, geen horizontaal scrollen, knoppen in de kop alleen als icoon |

## Automatische tests

```
node tests/sync.test.mjs         # positie van de boot en actief punt
php tests/validatie.test.php     # 17 controles op de servervalidatie
```

Beide slagen op 4 december 2026.

## Nog te testen

- T16 en alle bediening met vingers op het echte digibord, ook met meerdere vingers tegelijk
- Safari op Mac en iPad. Het H.264-bestand is gecontroleerd met AVFoundation, maar niet in Safari zelf.
- Firefox en Edge
- Gebruikerstest met een familie (TO hoofdstuk 9)
