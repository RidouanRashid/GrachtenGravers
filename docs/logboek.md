# Logboek – Ontmoet de Oudegracht

Wat er per dag is gedaan, met de commits in [GrachtenGravers](https://github.com/RidouanRashid/GrachtenGravers). De planning staat op het Trello-bord *Ontmoet de Oudegracht (HUA)*.

## 11 november 2026 – Ridouan

- Repository aangemaakt (`3da478f`).
- Documenten (debriefing, offerte, plan van aanpak, technisch ontwerp) en een eerste schets van de site toegevoegd (`27b307a`).

## 27 november 2026 – Jelle

- Technisch ontwerp en bronmateriaal van HUA doorgenomen. 48 Trello-kaarten opgesteld (setup, database, API, frontend, CMS, beveiliging, testen, oplevering).
- Database gebouwd: vijf tabellen volgens TO hoofdstuk 4, twee databasegebruikers (API alleen lezen) en een seed met de 8 punten en 18 archiefbeelden uit het bronmateriaal.
- API (`punten.php`, `route.php`), publieke site (video, Leaflet-kaart die meevaart, infopaneel, tijdlijn, startscherm, ruststand) en het CMS (inloggen met blokkade, punten, bronnen, route, instellingen).
- Beveiliging: CSRF-tokens, servervalidatie, escapen van alle uitvoer, veilige uploads, `.htaccess` voor HTTPS en de uploadmap.
- T01–T15 getest (zie `docs/testrapport.md`). Trello bijgewerkt: 35 kaarten naar Klaar.
- Nog zonder film: een plaatshoudervideo met tijdcode.

## 4 december 2026 – Jelle

Het werk van 27 november stond nog lokaal en is vandaag in één keer op GitHub gezet (`bfc9936`). Daarna is per verbetering apart gecommit.

| Tijd | Commit | Wat |
|---|---|---|
| 09:42 | `bfc9936` | Site, CMS en database op GitHub. De oude schets is verwijderd, wachtwoorden staan niet in git. |
| — | (in `bfc9936`) | Stijl overgenomen van hetutrechtsarchief.nl. De film uit 1929 is verwerkt, omgezet naar H.264, en de route is afgestemd op de brugdoorgangen. Kaarttegels gerepareerd (Referrer-Policy). |
| 09:58 | `7b10643` | Startbeeld uit de film, slotkaart, afgelegde route rood op de kaart, animaties |
| 10:18 | `b839e06` | Beheerders in het CMS, geluidsknop, bladeren in de lichtbak, sneltoetsen |
| 11:04 | `a90af1f` | Popup met alle informatie bij aankomst op een punt |
| 11:30 | `3009682` | Verbeterplan op basis van de beoordelingsrubric |
| 11:30 | `7781ddb` | Uitleg "Zo werkt het" na het startscherm; achtergrond inert achter lagen |
| 11:30 | `4f07122` | iPad liggend: video en kaart naast elkaar |
| 11:32 | `7751c51` | Zoomen op de kaart en op archieffoto's |
| 11:32 | `b32c1ca` | Toegankelijkheid en foutmelding als de film niet laadt |
| 11:34 | `1532ce7` | CMS: eigen wachtwoord wijzigen, "Speel vanaf hier", uitleg per pagina |
| 11:34 | `ff318b3` | Zelftest voor de servervalidatie |

Ook vandaag: testrapport, logboek en demo-draaiboek geschreven, en Trello bijgewerkt (6 nieuwe kaarten in Klaar).

Daarna is het product naast de vragen en antwoorden van HUA gelegd. Ontbrekend waren geluiden, taalkeuze, een scherm dat van een afstand trekt en een toegankelijkheidsverklaring:

| Commit | Wat |
|---|---|
| `3602c25` | Geluiden: water en motor, bel bij aankomst, klik bij tikken (Web Audio, geen bestanden) |
| `9fff4b3` | Startscherm: film speelt stil op de achtergrond |
| `9b95eca` | Toegankelijkheidspagina met tekstversie van de film |
| `80785af` | Engelse teksten in database, API en CMS |
| `1a4e502` | Taalkeuze Nederlands/Engels op de site |

## Keuzes en waarom

- **Eigen CMS in PHP, geen WordPress** (TO hoofdstuk 5): het koppelen van punten aan tijden in de film en aan een plek op de kaart past niet in een standaard-CMS.
- **De tijd van de video is de enige bron van waarheid**: kaart, boot, paneel en popup volgen `video.currentTime`. Tikken op een punt zet alleen de tijd. Daardoor lopen film en kaart nooit uit de pas.
- **Route op brugdoorgangen**: de momenten waarop de boot onder een brug vaart, zijn gemeten aan de helderheid van het beeld (onder een brug wordt het donker) en vergeleken met de archieffoto's.
- **Stijl van de huidige HUA-site** in plaats van de huisstijlmanual uit 2008, omdat bezoekers de site kennen.
- **Wachtwoorden buiten git** (`config.example.php`), omdat de repository openbaar is.
