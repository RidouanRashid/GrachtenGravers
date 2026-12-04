// Teksten van de site in het Nederlands en het Engels. De inhoud van punten en bronnen komt uit de
// database (velden met _en); leeg Engels valt terug op het Nederlands.
const TEKSTEN = {
  nl: {
    paginaTitel: 'Ontmoet de Oudegracht · Het Utrechts Archief',
    titel: 'Ontmoet de Oudegracht',
    andereTaal: 'English',
    andereTaalKort: 'EN',
    andereTaalCode: 'en',
    geluid: 'Geluid',
    opnieuw: 'Opnieuw',
    filmSectie: 'Film uit 1929',
    filmLabel: 'Film uit 1929: een boottocht over de Oudegracht',
    filmBeschrijving: 'Zwart-witfilm zonder geluid uit 1929. Een boot vaart over de Oudegracht van de Hamburgerbrug naar het stadhuis. Een tekstversie staat op de pagina Toegankelijkheid.',
    vorig: 'Vorig punt',
    volgend: 'Volgend punt',
    afspelen: 'Afspelen',
    pauze: 'Pauze',
    tijdlijn: 'Tijdlijn van de film',
    kaartLabel: 'Kaart met de route van de boot',
    startTag: 'Expo · 900 jaar Oudegracht',
    startTekst: 'Vaar mee door de Oudegracht van 1929. Wat zie je onderweg?',
    startKnop: 'Tik om te varen',
    toegankelijkheid: 'Toegankelijkheid',
    tekstversie: 'Tekstversie van de film',
    introLabel: 'Zo werkt het',
    introTitel: 'Vaar mee door 1929',
    stap1Kop: 'Kijk naar de film.',
    stap1: 'Een boot vaart in 1929 over de Oudegracht, van de Hamburgerbrug naar het stadhuis.',
    stap2Kop: 'Volg de boot op de kaart.',
    stap2: 'Tik op een nummer op de kaart of de tijdlijn om erheen te varen.',
    stap3Kop: 'Ontdek elke plek.',
    stap3: "Bij elk punt opent een kaartje met het verhaal en foto's uit het archief.",
    lieverLezen: 'Liever lezen? Bekijk de',
    tekstversieLink: 'tekstversie van de film',
    startTocht: 'Start de tocht',
    bronDialoog: 'Bron uit het archief',
    sluiten: 'Sluiten',
    vorigeBron: 'Vorige bron',
    volgendeBron: 'Volgende bron',
    welkom: 'Welkom aan boord',
    welkomTitel: 'Vaar mee door de Oudegracht',
    hint: 'Tik op een nummer op de kaart of de tijdlijn om erheen te varen ›',
    punt: (nr, totaal) => `Punt ${nr} van ${totaal}`,
    leesMeer: 'Lees meer',
    leesMinder: 'Lees minder',
    uitArchief: 'Uit het archief',
    bekijkGroot: (titel) => `Bekijk ${titel} groot`,
    verder: 'Verder varen',
    aangekomen: 'Aangekomen',
    einde: 'Einde van de tocht',
    eindeTekst: (n) => `Je hebt ${n} plekken langs de Oudegracht gezien, zoals ze er in 1929 uitzagen.`,
    nogEens: 'Nog een keer varen',
    teller: (i, n) => `${i} van ${n}`,
    archiefnummer: 'archiefnummer',
    zoomHint: 'tik op de foto om in te zoomen',
    vaarNaar: (titel) => `Vaar naar ${titel}`,
    filmFout: 'De film kan nu niet worden afgespeeld. De kaart en de verhalen werken wel: tik op een nummer.',
    inzoomen: 'Inzoomen',
    uitzoomen: 'Uitzoomen',
  },
  en: {
    paginaTitel: 'Meet the Oudegracht · Het Utrechts Archief',
    titel: 'Meet the Oudegracht',
    andereTaal: 'Nederlands',
    andereTaalKort: 'NL',
    andereTaalCode: 'nl',
    geluid: 'Sound',
    opnieuw: 'Restart',
    filmSectie: 'Film from 1929',
    filmLabel: 'Film from 1929: a boat trip on the Oudegracht',
    filmBeschrijving: 'Black-and-white silent film from 1929. A boat sails along the Oudegracht from the Hamburgerbrug to the city hall. A text version (in Dutch) is on the Accessibility page.',
    vorig: 'Previous stop',
    volgend: 'Next stop',
    afspelen: 'Play',
    pauze: 'Pause',
    tijdlijn: 'Film timeline',
    kaartLabel: "Map of the boat's route",
    startTag: 'Exhibition · 900 years of the Oudegracht',
    startTekst: 'Sail along the Oudegracht of 1929. What will you see on the way?',
    startKnop: 'Tap to set sail',
    toegankelijkheid: 'Accessibility',
    tekstversie: 'Text version of the film (Dutch)',
    introLabel: 'How it works',
    introTitel: 'Sail through 1929',
    stap1Kop: 'Watch the film.',
    stap1: 'In 1929 a boat sails along the Oudegracht, from the Hamburgerbrug to the city hall.',
    stap2Kop: 'Follow the boat on the map.',
    stap2: 'Tap a number on the map or the timeline to sail there.',
    stap3Kop: 'Discover every place.',
    stap3: 'At each stop a card opens with the story and photos from the archive.',
    lieverLezen: 'Rather read? See the',
    tekstversieLink: 'text version of the film (in Dutch)',
    startTocht: 'Start the trip',
    bronDialoog: 'Source from the archive',
    sluiten: 'Close',
    vorigeBron: 'Previous source',
    volgendeBron: 'Next source',
    welkom: 'Welcome aboard',
    welkomTitel: 'Sail along the Oudegracht',
    hint: 'Tap a number on the map or the timeline to sail there ›',
    punt: (nr, totaal) => `Stop ${nr} of ${totaal}`,
    leesMeer: 'Read more',
    leesMinder: 'Read less',
    uitArchief: 'From the archive',
    bekijkGroot: (titel) => `Enlarge photo: ${titel}`,
    verder: 'Sail on',
    aangekomen: 'Arrived',
    einde: 'End of the trip',
    eindeTekst: (n) => `You have seen ${n} places along the Oudegracht, as they looked in 1929.`,
    nogEens: 'Sail again',
    teller: (i, n) => `${i} of ${n}`,
    archiefnummer: 'archive number',
    zoomHint: 'tap the photo to zoom in',
    vaarNaar: (titel) => `Sail to ${titel}`,
    filmFout: 'The film cannot be played right now. The map and the stories still work: tap a number.',
    inzoomen: 'Zoom in',
    uitzoomen: 'Zoom out',
  },
};

// Web: de taal van de browser. Kiosk (Nederlandse browser): Nederlands.
export const standaardTaal = (navigator.language || 'nl').toLowerCase().startsWith('en') ? 'en' : 'nl';
let taal = 'nl';

export const huidigeTaal = () => taal;

export function t(sleutel, ...args) {
  const waarde = TEKSTEN[taal][sleutel] ?? TEKSTEN.nl[sleutel] ?? sleutel;
  return typeof waarde === 'function' ? waarde(...args) : waarde;
}

/** Tekstveld uit de database in de huidige taal, met terugval op het Nederlands. */
export const veld = (obj, naam) => (taal === 'en' && obj?.[`${naam}_en`]) || obj?.[naam] || '';

/** Wisselt de taal: vaste teksten met data-t / data-t-label, daarna laat 'taalwissel' de modules hertekenen. */
export function zetTaal(nieuw) {
  taal = TEKSTEN[nieuw] ? nieuw : 'nl';
  document.documentElement.lang = taal;
  document.title = t('paginaTitel');
  document.querySelectorAll('[data-t]').forEach((el) => { el.textContent = t(el.dataset.t); });
  document.querySelectorAll('[data-t-label]').forEach((el) => { el.setAttribute('aria-label', t(el.dataset.tLabel)); });
  document.querySelectorAll('.taal-knop').forEach((el) => { el.lang = t('andereTaalCode'); });
  dispatchEvent(new Event('taalwissel'));
}
