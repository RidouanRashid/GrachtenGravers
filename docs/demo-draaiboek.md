# Draaiboek demovideo en presentatie

Voor de demovideo (webapp + CMS) en de presentatie bij Het Utrechts Archief op 7 december 2026. Duur van de video: ongeveer 4 minuten.

## Voorbereiding

- Site op 1920×1080, of op het digibord. Geluid aan.
- Browser in kioskmodus, of met de adresbalk verborgen.
- In een tweede tabblad het CMS: ingelogd met een demo-account.

## Demovideo

| Tijd | Wat je laat zien | Wat je zegt |
|---|---|---|
| 0:00 | Startscherm met de still uit de film | "In 2027 bestaat de Oudegracht 900 jaar. Deze site laat de film uit 1929 zien, met een kaart die meevaart." |
| 0:15 | Tik om te varen → uitleg "Zo werkt het" | "Bezoekers van alle leeftijden snappen in drie stappen hoe het werkt." |
| 0:30 | Start de tocht → popup bij de Gaardbrug | "Bij elke plek stopt de boot even. Dit kaartje vertelt het verhaal, met foto's uit het archief." |
| 0:50 | Foto openen, inzoomen, bladeren | "De foto's komen uit de beeldbank. Je kunt inzoomen en naar de volgende foto vegen." |
| 1:10 | Verder varen, kaart volgt de boot, rode lijn groeit | "De kaart volgt de boot. Rood is wat je al gevaren hebt." |
| 1:30 | Tik op 7 op de kaart → Kalisbrug | "Je kunt ook meteen naar een plek varen." |
| 1:45 | Geluid uit en aan, Opnieuw | Kort laten zien |
| 2:00 | Slotkaart aan het einde (van tevoren naar 180 s springen) | "Aan het einde nodigt de site uit om nog een keer te varen. Na drie minuten zonder aanraking gaat hij terug naar het begin." |
| 2:15 | iPad of smartphone | "Thuis werkt het ook, op tablet en telefoon." |
| 2:30 | CMS: dashboard → Punten → punt wijzigen | "Medewerkers passen alles zelf aan, zonder code." |
| 2:50 | Gebruik huidige tijd, Speel vanaf hier, klik op de kaart | "Een tijd stel je in door de film te pauzeren. Een plek door op de kaart te klikken." |
| 3:15 | Bronnen: foto toevoegen | "Foto's kunnen worden geüpload of als link uit de beeldbank geplakt." |
| 3:35 | Beheerders | "Accounts maak je hier aan. Er is bewust geen registratiepagina, en na vijf foute pogingen volgt een blokkade." |
| 3:50 | Terug naar de site, herladen | "Wijzigingen staan direct op het scherm." |

## Presentatie: keuzes onderbouwen

1. **Het probleem:** de film uit 1929 zegt weinig zonder context. Bezoekers willen weten waar ze zijn en wat ze zien.
2. **De oplossing:** film, kaart en verhalen lopen synchroon. De tijd van de film stuurt alles.
3. **Voor families:** grote knoppen (64 px), korte teksten voor kinderen, "Lees meer" voor volwassenen, uitleg vooraf.
4. **Huisstijl:** aangesloten bij hetutrechtsarchief.nl, zodat het voelt als een product van HUA.
5. **Beheer door HUA:** eigen CMS, omdat tijden en kaartposities in een standaard-CMS niet goed te beheren zijn.
6. **Veiligheid:** inlogblokkade, CSRF-bescherming, servervalidatie, veilige uploads, twee databasegebruikers.
7. **Getest:** de 16 testcases uit het TO plus de nieuwe functies; zie het testrapport.
8. **Nog nodig van HUA:** de film in hogere resolutie, het digibord om op te testen, controle van twee teksten en de positie van de Kalisbrug.
