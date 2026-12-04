// De tijd van de video is de enige bron van waarheid. Kaart, boot en paneel volgen video.currentTime.
import { initVideo } from './video.js';
import { initKaart } from './kaart.js';
import { initPaneel } from './paneel.js';
import { bel, klik } from './geluid.js';
import { zetTaal, huidigeTaal, standaardTaal } from './taal.js';

const RUSTSTAND = 3 * 60 * 1000;

/** Positie van de boot op tijd t: lineaire interpolatie tussen de twee ijkpunten rond t. */
export function positieOp(route, t) {
  if (!route.length) return null;
  if (t <= route[0].tijd) return [route[0].lat, route[0].lng];
  for (let i = 1; i < route.length; i++) {
    const b = route[i];
    if (t <= b.tijd) {
      const a = route[i - 1];
      const f = (t - a.tijd) / (b.tijd - a.tijd || 1);
      return [a.lat + f * (b.lat - a.lat), a.lng + f * (b.lng - a.lng)];
    }
  }
  const z = route[route.length - 1];
  return [z.lat, z.lng];
}

/** Het punt waarvan tijd_start <= t < tijd_eind, of null. */
export function actiefPunt(punten, t) {
  return punten.find((p) => t >= p.tijd_start && t < p.tijd_eind) ?? null;
}

async function haal(url) {
  const r = await fetch(url);
  if (!r.ok) throw new Error(`${url}: ${r.status}`);
  return r.json();
}

export async function start() {
  const video = document.getElementById('video');
  const startscherm = document.getElementById('start');
  const paneelEl = document.getElementById('paneel');

  let punten, route;
  try {
    [punten, route] = await Promise.all([haal('api/punten.php'), haal('api/route.php')]);
  } catch (fout) {
    console.error(fout);
    paneelEl.innerHTML = '<h2>Even geduld</h2><p class="kort">De gegevens konden niet worden geladen. We proberen het zo opnieuw.</p>';
    setTimeout(() => location.reload(), 15000); // kiosk: vanzelf herstellen na een netwerkhapering
    return;
  }

  // Tikken op een punt zet alleen de tijd van de video. De lus hieronder doet de rest.
  let popupGevraagd = false; // na een tik op een punt ook een popup als de film stilstaat
  const naar = (p) => {
    video.currentTime = p.tijd_start + 0.05;
    if (p !== vorige) return void (popupGevraagd = true);
    video.pause(); // al bij dit punt: de lus ziet geen wissel, dus popup hier
    bel();
    paneel.toonPopup(p, punten.indexOf(p) + 1, punten.length, () => video.play().catch(() => {}));
  };
  const paneel = initPaneel(paneelEl, () => video.pause());
  const kaart = initKaart(document.getElementById('kaart'), route, punten, naar);
  const bediening = initVideo(video, punten, naar);

  let vorige;
  let einde = false; // aan het einde blijft de slotkaart staan tot iemand terugspringt
  (function lus() {
    const t = video.currentTime;
    const pos = positieOp(route, t);
    if (pos) kaart.zetBoot(pos, t);
    const p = actiefPunt(punten, t);
    if (p !== vorige && !einde) {
      vorige = p;
      kaart.markeer(p?.id);
      bediening.markeer(p?.id);
      paneel.toon(p, p ? punten.indexOf(p) + 1 : 0, punten.length);
      // Aangekomen bij een punt (tijdens het varen of na een tik): popup met alle informatie, film wacht.
      if (p && (popupGevraagd || !video.paused)) {
        video.pause();
        bel();
        paneel.toonPopup(p, punten.indexOf(p) + 1, punten.length, () => video.play().catch(() => {}));
      }
      popupGevraagd = false;
    }
    bediening.voortgang(t);
    requestAnimationFrame(lus);
  })();

  // Taal: knop in de kop en op het startscherm. Web: taal van de browser; kiosk: Nederlands.
  document.querySelectorAll('.taal-knop').forEach((knop) => knop.addEventListener('click', (e) => {
    e.stopPropagation(); // op het startscherm niet meteen de tocht starten
    zetTaal(huidigeTaal() === 'nl' ? 'en' : 'nl');
  }));
  zetTaal(standaardTaal);

  // Einde van de film: slotkaart met 'Nog een keer varen'
  video.addEventListener('ended', () => { einde = true; paneel.toonEinde(punten.length); });
  // Na het einde terugspringen: de slotkaart weg, het paneel volgt weer de film.
  video.addEventListener('seeking', () => { if (einde) { einde = false; vorige = undefined; } });
  paneelEl.addEventListener('click', (e) => {
    if (e.target.closest('[data-opnieuw]')) document.getElementById('opnieuw').click();
  });

  // Startscherm: de film speelt stil op de achtergrond, zodat het scherm ook van een afstand trekt.
  const startFilm = startscherm.querySelector('.start-film');
  const rustig = matchMedia('(prefers-reduced-motion: reduce)');
  const startFilmAan = (aan) => { if (aan && !rustig.matches) startFilm.play().catch(() => {}); else startFilm.pause(); };
  startFilmAan(true);

  // Daarna de uitleg 'Zo werkt het', daarna vaart de boot.
  const intro = document.getElementById('intro');
  startscherm.addEventListener('click', () => {
    startscherm.hidden = true;
    startFilmAan(false);
    intro.hidden = false;
    document.getElementById('intro-knop').focus({ preventScroll: true });
  });
  document.getElementById('intro-knop').addEventListener('click', () => {
    intro.hidden = true;
    video.play().catch(() => {});
  });
  document.getElementById('start-knop').focus();

  // Zolang er een laag open is (startscherm, uitleg, popup, lichtbak) is de rest van de pagina onbereikbaar voor tab en schermlezer.
  const lagen = ['start', 'intro', 'popup', 'lichtbak'].map((id) => document.getElementById(id));
  const achtergrond = [document.querySelector('.kop'), document.querySelector('.scherm')];
  new MutationObserver(() => {
    const open = lagen.some((l) => !l.hidden);
    achtergrond.forEach((el) => { el.inert = open; });
    lagen[2].inert = !lagen[3].hidden; // popup onder een open lichtbak
  }).observe(document.body, { subtree: true, attributes: true, attributeFilter: ['hidden'] });
  achtergrond.forEach((el) => { el.inert = !startscherm.hidden; });

  // Ruststand: 3 minuten geen aanraking en de film staat stil, dan terug naar het startscherm.
  let laatst = Date.now();
  for (const soort of ['pointerdown', 'keydown']) addEventListener(soort, () => { laatst = Date.now(); }, true);
  setInterval(() => {
    if (!video.paused) laatst = Date.now();
    if (startscherm.hidden && Date.now() - laatst > RUSTSTAND) {
      video.pause();
      video.currentTime = 0;
      paneel.sluitBron();
      paneel.sluitPopup(false);
      intro.hidden = true;
      video.muted = false; // volgende bezoeker begint weer met geluid
      zetTaal(standaardTaal); // en in de standaardtaal
      startscherm.hidden = false;
      startFilmAan(true);
      document.getElementById('start-knop').focus();
    }
  }, 1000);

  // Een zacht tikje bij elke knop, stip of marker: directe feedback (TO: elke tik geeft een reactie).
  addEventListener('pointerdown', (e) => {
    if (e.target.closest('button, .punt-marker, .leaflet-control-zoom a')) klik();
  }, true);

  // Kioskmodus: geen contextmenu.
  addEventListener('contextmenu', (e) => e.preventDefault());
}
