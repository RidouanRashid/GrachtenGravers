# GrachtenGravers
Officiële repo van Jelle Romijn en Ridouan Rashid voor de opdracht 6.1 - Module - Het Utrechts Archief (2026-2027).

## Ontmoet de Oudegracht

Informatieve site voor Het Utrechts Archief: de film uit 1929 met een kaart die meevaart, informatie per punt en bronnen uit het archief. PHP 8 + MySQL 8, vanilla JavaScript, Leaflet. Zie het Technisch Ontwerp in `docs/` voor de achtergrond.

```
public_html/      webroot: index.php, api/, admin/ (CMS), assets/, media/, uploads/
includes/         buiten de webroot: config.php, db.php, auth.php, functies.php, layout.php
database/         schema.sql, gebruikers.sql, seed.sql (inhoud HUA)
tools/            maak_beheerder.php, backup.sh
tests/            node tests/sync.test.mjs  en  php tests/validatie.test.php
docs/             technisch ontwerp, plan van aanpak, testrapport, logboek, demo-draaiboek, verbeterplan, bronmateriaal HUA
```

## Lokaal

1. Kopieer `includes/config.example.php` naar `includes/config.php` en vul de databasegegevens in. `config.php` staat bewust niet in git.
2. Maak de database aan en importeer `database/schema.sql`, `database/gebruikers.sql`, `database/seed.sql` en `database/engels.sql`.
   Draait er al een database van vóór 4 december 2026? Importeer dan eerst `database/migratie-engels.sql` en daarna `database/engels.sql`.
3. Maak de eerste beheerder met `php tools/maak_beheerder.php "Naam" email@voorbeeld.nl`. Daarna maak je nieuwe accounts in het CMS onder Beheerders.

Taal: Nederlands en Engels (knop in de kop en op het startscherm). Engelse teksten vul je in het CMS in; leeg = Nederlands.
Geluid: water en motor tijdens het varen, een bel bij elk punt, een tikje bij knoppen. Gemaakt met Web Audio in `assets/js/geluid.js`, zonder geluidsbestanden; de film zelf is stil.
Toegankelijkheid: `toegankelijkheid.php` met de verklaring en een tekstversie van de film.

Sneltoetsen op de site (desktop): spatie = afspelen/pauze, ← → = vorig/volgend punt, m = geluid aan/uit. In de lichtbak bladeren ← → tussen de bronnen.

In de Docker amp-stack (`~/Sites/localhost` = `/var/www/html`, database-host `mysql_db`):

- Site: http://localhost/utrechtarchief/public_html/
- CMS: http://localhost/utrechtarchief/public_html/admin/

## Live zetten

1. Upload `public_html/` naar de webroot en `includes/` één map hoger (naast `public_html`).
2. Maak de database aan en importeer `database/schema.sql`, `database/seed.sql` en `database/engels.sql`.
3. Zet de wachtwoorden in `database/gebruikers.sql` en voer het uit. Kopieer `includes/config.example.php` naar `includes/config.php` en zet dezelfde gegevens erin, met `'debug' => false`.
4. Maak een beheerder: `php tools/maak_beheerder.php "Naam" naam@hetutrechtsarchief.nl`
5. Zet de film in `public_html/media/` en vul het pad en de lengte in bij CMS > Instellingen.
6. Plan `tools/backup.sh` wekelijks in via cron.

## Digibord

Start Chrome in kioskmodus: `chrome --kiosk --noerrdialogs --disable-pinch --overscroll-history-navigation=0 https://…/`
CSS en JavaScript worden bij elk laden gecontroleerd (`Cache-Control: no-cache` in `.htaccess`), dus na een update is herladen genoeg.

Het startbeeld is een still uit de film: `public_html/media/startbeeld.jpg`. Een ander beeld kiezen, bijvoorbeeld op 32 s: `ffmpeg -ss 32 -i public_html/media/oudegracht-film.mp4 -frames:v 1 -q:v 3 public_html/media/startbeeld.jpg`

## Nog te doen met HUA

- De film (Polygoon, 1929) staat in `media/oudegracht-film.mp4`: 182,8 s, 768×576, H.264 met AAC-geluid, dus ook voor Safari. Vraag HUA om een versie in hogere resolutie voor het digibord. Een nieuwe versie omzetten: `ffmpeg -i bron.mp4 -c:v libx264 -preset slow -crf 20 -pix_fmt yuv420p -g 25 -c:a aac -b:a 128k -movflags +faststart oudegracht-film.mp4` (`-g 25` houdt het springen over de tijdlijn vlot).
- De route volgt de momenten waarop de boot onder een brug vaart: Hamburgerbrug 7 s, Gaardbrug 57 s, Maartensbrug 107 s, Kalisbrug 130 s, Stadhuisbrug vanaf 156 s. De begin- en eindtijden van de punten daartussen zijn een redelijke indeling; laat HUA ze nalopen.
- Bij Café De Postillon en Lijnmarkt / Lichte Gaard stond geen tekst in het bronmateriaal. Die teksten zijn geschreven op basis van de bijschriften in het archief: laat HUA ze nalezen.
- De archiefbeelden komen rechtstreeks van images.memorix.nl. Zonder internet op het digibord: download ze en upload ze in het CMS.
