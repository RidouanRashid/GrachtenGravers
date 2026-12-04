# Verbeterplan op basis van de beoordelingsrubric

Analyse van *Ontmoet de Oudegracht* tegen `Beoordeling_UA_rubrics.xlsx` (4 december 2026). De inschatting "nu" is de stand vóór de verbeteringen hieronder.
Per onderdeel: wat de rubric vraagt voor een 4 (excellent), waar we staan, en wat er beter kan.

| Onderdeel | Weging | Inschatting nu | Belangrijkste gat |
|---|---|---|---|
| Eindproduct (webapplicatie) | 40% | 3 | geen intro-popup, geen zoom op foto's, iPad liggend: kaart buiten beeld |
| Technische realisatie / code | 25% | 3 | weinig, grote commits; foutafhandeling video ontbreekt; weinig tests |
| CMS | 15% | 3 | eigen wachtwoord wijzigen ontbreekt; weinig uitleg voor niet-technische gebruikers |
| Documentatie | 10% | 2 | testrapport en logboek ontbreken |
| Presentatie & demo | 10% | – | nog niet gemaakt; geen draaiboek voor demo-video |

## 1. Eindproduct (40%)

Rubric 4: *alle functionele eisen (scroll, zoom, hotspots op alle relevante punten, geluid, intro-popup, evt. mini-map), sterke aansluiting bij HUA-huisstijl, toegankelijk, snel en soepel op iPad en digibord.*

| Eis | Stand | Actie |
|---|---|---|
| Scroll (door de film) | ✔ tijdlijn slepen, vorig/volgend | – |
| Zoom | ◐ kaart alleen met + en −; foto's niet | **Knijpen op de kaart toestaan; inzoomen en verschuiven in de lichtbak** |
| Hotspots op alle punten | ✔ 8 punten, popup bij aankomst | – |
| Geluid | ✔ aan/uit-knop | – |
| Intro-popup | ✗ alleen startscherm | **Uitleg-popup "Zo werkt het" na *Tik om te varen*** |
| Mini-map / positie-indicator | ✔ kaart met boot, afgelegde route, tijdlijn | – |
| HUA-huisstijl | ✔ stijl van hetutrechtsarchief.nl | – |
| iPad / digibord | ◐ iPad liggend (1024×768): kaart valt onder de vouw | **Liggend altijd video en kaart naast elkaar** |
| Toegankelijkheid | ◐ goede basis; boot-marker zonder `aria-hidden`, video zonder label, achtergrond blijft bedienbaar achter popup | **`aria-hidden`, label, achtergrond `inert` bij popup/lichtbak** |

## 2. Technische realisatie / code (25%)

Rubric 4: *helder ontwerp, nette architectuur, Git consistent met duidelijke commits, performance en foutafhandeling goed geregeld.*

- Git: tot nu toe drie grote commits. **Vanaf nu één commit per verbetering**, met een duidelijke boodschap.
- Foutafhandeling: als de film niet laadt, ziet de bezoeker een zwart vlak. **Melding tonen en de rest van de site laten werken.**
- Tests: alleen `tests/sync.test.mjs`. **Test toevoegen voor de servervalidatie (PHP).**

## 3. CMS (15%)

Rubric 4: *compleet, intuïtief voor niet-technische gebruikers, alle content beheren, robuust en toegankelijk.*

- **Eigen wachtwoord wijzigen** (nu alleen via de terminal of een nieuw account).
- **"Speel vanaf hier"** naast de tijdvelden, zodat een medewerker een ingestelde tijd direct kan controleren.
- **Korte uitleg bovenaan elke CMS-pagina** in gewone taal.

## 4. Documentatie (10%)

Rubric 4: *debriefing, plan van aanpak, offerte, planning, testrapport en logboek compleet en professioneel.*

- Aanwezig: debriefing, plan van aanpak, offerte, technisch ontwerp (`docs/`), planning (Trello), commitgeschiedenis.
- **Testrapport schrijven** (`docs/testrapport.md`): T01–T16 plus de nieuwe functies, met methode en uitkomst.
- **Logboek schrijven** (`docs/logboek.md`): wat er per dag is gedaan, met verwijzing naar de commits.

## 5. Presentatie & demo (10%)

Rubric 4: *sterke presentatie en demovideo, product en CMS goed getoond, keuzes onderbouwd.*

- **Draaiboek voor de demovideo en de presentatie** (`docs/demo-draaiboek.md`): volgorde, wat je laat zien en welke keuzes je uitlegt. De video opnemen en presenteren doen jullie zelf.

## Uitvoering

Volgorde op impact (weging × gat). Elke stap is apart getest en gecommit.

| # | Stap | Status | Commit |
|---|---|---|---|
| 1 | Intro-popup "Zo werkt het" | ✔ | `7781ddb` |
| 2 | iPad liggend: video en kaart naast elkaar | ✔ | `4f07122` |
| 3 | Zoom: knijpen op de kaart, inzoomen op foto's | ✔ | `7751c51` |
| 4 | Toegankelijkheid: `aria-hidden`, labels, `inert` achter lagen | ✔ | `7781ddb`, `b32c1ca` |
| 5 | Foutmelding als de film niet laadt | ✔ | `b32c1ca` |
| 6 | CMS: eigen wachtwoord, "Speel vanaf hier", uitleg per pagina | ✔ | `1532ce7` |
| 7 | PHP-test voor de validatie | ✔ | `ff318b3` |
| 8 | Testrapport, logboek en demo-draaiboek | ✔ | zie `docs/` |

## Wat nog bij jullie ligt

- Demovideo opnemen volgens `docs/demo-draaiboek.md` en de presentatie maken.
- Testen op het echte digibord (T16, touch met meerdere vingers), in Safari op iPad, en de gebruikerstest met een familie.
- De film in hogere resolutie en de controle van de teksten en de Kalisbrug door HUA.

## Vragen en antwoorden van HUA

| Vraag | Antwoord HUA | Stand |
|---|---|---|
| Taal instellen | Wens, geen must | ✔ Nederlands en Engels |
| Huisstijl | Huisstijldocument aangeleverd | ◐ Stijl van hetutrechtsarchief.nl; logo, slashes en lettertype uit het document. Leg deze keuze uit in de presentatie. |
| Video in beeld | Vrij | ✔ De film is de basis |
| Quiz of game | Mag | – Niet gebouwd |
| Geluid | Geen muziek, wel geluiden | ✔ Water, motor, bel en klik |
| Toegankelijkheid | Richtlijnen Rijksoverheid | ✔ Basis plus verklaring en tekstversie van de film; een officiële audit ontbreekt nog |
| Begin | Korte uitleg in een wegklikbare popup, aantrekkelijk op afstand | ✔ "Zo werkt het", film op de achtergrond van het startscherm |
| Bediening video | Slepen of knoppen, vrij | ✔ Tijdlijn slepen, knoppen, kaart |
| Animaties | Ondersteunend en functioneel | ✔ Uit bij minder beweging |
| Laten zien waar je bent | Misschien een mini-map | ✔ Kaart met boot en afgelegde route, tijdlijn, "Punt 3 van 8" |
