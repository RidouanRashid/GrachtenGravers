// Infopaneel bij het actieve punt, en de lichtbak om een bron groot te bekijken.
import { t, veld, huidigeTaal } from './taal.js';

const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
const alinea = (tekst) => String(tekst ?? '').split(/\n\s*\n/).map((a) => `<p>${esc(a.trim())}</p>`).join('');
const isPdf = (b) => /\.pdf$/i.test(b.bestand);
// shortcut: kleine versie werkt alleen voor archiefbeelden van images.memorix.nl; eigen uploads tonen we op ware grootte.
const klein = (url) => url.replace('/thumb/1920x1080/', '/thumb/640x480/');
// Kaartkleuren van hetutrechtsarchief.nl, om de beurt per punt.
const KLEUREN = ['var(--groen)', 'var(--rood)', 'var(--blauw)', 'var(--paars)'];
const bronnenHtml = (bronnen) => (bronnen.length ? `<h3>${t('uitArchief')}</h3><ul class="bronnen">${bronnen.map((b, i) => `<li>
  <button type="button" data-bron="${i}" aria-label="${t('bekijkGroot', esc(veld(b, 'titel')))}">
    ${isPdf(b) ? '<span class="pdf">PDF</span>' : `<img src="${esc(klein(b.bestand))}" alt="" loading="lazy">`}
    <span>${esc(veld(b, 'titel'))}${b.jaar ? ` (${esc(b.jaar)})` : ''}</span>
  </button></li>`).join('')}</ul>` : '');

export function initPaneel(el, opBron) {
  const lb = document.getElementById('lichtbak');
  const lbMedia = lb.querySelector('.lb-media');
  const lbTekst = lb.querySelector('figcaption');
  const sluitKnop = lb.querySelector('.sluit');
  const vorigeKnop = lb.querySelector('.lb-vorige');
  const volgendeKnop = lb.querySelector('.lb-volgende');
  let bronnen = [];
  let huidig = 0;
  let terug = null;

  function toonBron(i) {
    huidig = (i + bronnen.length) % bronnen.length; // rondbladeren: na de laatste komt de eerste
    const b = bronnen[huidig];
    lbMedia.innerHTML = isPdf(b)
      ? `<iframe src="${esc(b.bestand)}" title="${esc(veld(b, 'titel'))}"></iframe>`
      : `<img src="${esc(b.bestand)}" alt="${esc(veld(b, 'titel'))}">`;
    lbTekst.innerHTML = `<strong>${esc(veld(b, 'titel'))}${b.jaar ? ` (${esc(b.jaar)})` : ''}</strong>
      ${veld(b, 'bijschrift') ? `<span>${esc(veld(b, 'bijschrift'))}</span>` : ''}
      <small>${bronnen.length > 1 ? `${t('teller', huidig + 1, bronnen.length)} · ` : ''}Het Utrechts Archief${b.archiefnummer ? ` · ${t('archiefnummer')} ${esc(b.archiefnummer)}` : ''}${isPdf(b) ? '' : ` · ${t('zoomHint')}`}</small>`;
    zetZoom(1);
  }

  // Zoom in de lichtbak: tik = 2× op die plek (of terug), slepen = verschuiven, knijpen/scrollwiel/+ − = zoomen.
  const zoom = { s: 1, x: 0, y: 0 };
  const foto = () => lbMedia.querySelector('img');
  function zetZoom(s, x = zoom.x, y = zoom.y) {
    zoom.s = Math.min(4, Math.max(1, s));
    if (zoom.s === 1) { x = 0; y = 0; }
    zoom.x = x;
    zoom.y = y;
    const img = foto();
    if (img) img.style.transform = `translate(${x}px, ${y}px) scale(${zoom.s})`;
    lb.classList.toggle('ingezoomd', zoom.s > 1);
  }
  const vingers = new Map();
  let knijp = null;
  let sleep = null;
  let bewogen = false;
  const afstand = ([a, b]) => Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY);
  lbMedia.addEventListener('pointerdown', (e) => {
    if (!foto()) return;
    e.stopPropagation(); // geen veeg- of achtergrondtik van de lichtbak zelf
    try { lbMedia.setPointerCapture(e.pointerId); } catch { /* pointer al weg */ }
    vingers.set(e.pointerId, e);
    if (vingers.size === 2) knijp = { d: afstand([...vingers.values()]), s: zoom.s };
    else { sleep = { px: e.clientX, py: e.clientY, x: zoom.x, y: zoom.y }; bewogen = false; }
  });
  lbMedia.addEventListener('pointermove', (e) => {
    if (!vingers.has(e.pointerId)) return;
    vingers.set(e.pointerId, e);
    if (knijp && vingers.size === 2) {
      bewogen = true;
      zetZoom(knijp.s * afstand([...vingers.values()]) / knijp.d);
    } else if (sleep) {
      const dx = e.clientX - sleep.px;
      const dy = e.clientY - sleep.py;
      if (Math.hypot(dx, dy) > 8) bewogen = true;
      if (zoom.s > 1) zetZoom(zoom.s, sleep.x + dx, sleep.y + dy);
    }
  });
  lbMedia.addEventListener('pointerup', (e) => {
    if (!vingers.has(e.pointerId)) return;
    e.stopPropagation();
    vingers.delete(e.pointerId);
    if (vingers.size < 2) knijp = null;
    if (vingers.size || !sleep) return;
    const dx = e.clientX - sleep.px;
    if (!bewogen) {
      const r = foto().getBoundingClientRect();
      if (zoom.s > 1) zetZoom(1);
      else zetZoom(2, -(e.clientX - (r.left + r.width / 2)), -(e.clientY - (r.top + r.height / 2)));
    } else if (zoom.s === 1 && Math.abs(dx) > 60 && bronnen.length > 1) {
      toonBron(huidig + (dx < 0 ? 1 : -1)); // vegen naar de volgende foto, alleen als je niet bent ingezoomd
    }
    sleep = null;
  });
  lbMedia.addEventListener('pointercancel', (e) => { vingers.delete(e.pointerId); knijp = null; sleep = null; });
  lbMedia.addEventListener('wheel', (e) => {
    if (!foto()) return;
    e.preventDefault();
    zetZoom(zoom.s * (e.deltaY < 0 ? 1.2 : 1 / 1.2));
  }, { passive: false });

  function openBron(i, knop) {
    opBron();
    terug = knop;
    vorigeKnop.hidden = volgendeKnop.hidden = bronnen.length < 2;
    toonBron(i);
    lb.hidden = false;
    sluitKnop.focus();
  }

  function sluitBron() {
    if (lb.hidden) return;
    lb.hidden = true;
    lbMedia.replaceChildren();
    terug?.focus();
  }

  sluitKnop.addEventListener('click', sluitBron);
  vorigeKnop.addEventListener('click', () => toonBron(huidig - 1));
  volgendeKnop.addEventListener('click', () => toonBron(huidig + 1));
  addEventListener('keydown', (e) => {
    if (lb.hidden) {
      if (e.key === 'Escape') sluitPopup();
      return;
    }
    if (e.key === 'Escape') sluitBron();
    if (e.key === 'ArrowLeft' && bronnen.length > 1) toonBron(huidig - 1);
    if (e.key === 'ArrowRight' && bronnen.length > 1) toonBron(huidig + 1);
    if (e.key === '+' || e.key === '=') zetZoom(zoom.s * 1.5);
    if (e.key === '-') zetZoom(zoom.s / 1.5);
  });
  // Vegen: meer dan 60 px opzij is bladeren, geen tik op de achtergrond.
  let startX = null;
  let geveegd = false;
  lb.addEventListener('pointerdown', (e) => { startX = e.clientX; geveegd = false; });
  lb.addEventListener('pointerup', (e) => {
    const dx = startX === null ? 0 : e.clientX - startX;
    startX = null;
    if (Math.abs(dx) > 60 && bronnen.length > 1) { geveegd = true; toonBron(huidig + (dx < 0 ? 1 : -1)); }
  });
  lb.addEventListener('click', (e) => { if (e.target === lb && !geveegd) sluitBron(); });

  el.addEventListener('click', (e) => {
    const meer = e.target.closest('.lees-meer');
    if (meer) {
      const lang = el.querySelector('.lang');
      lang.hidden = !lang.hidden;
      meer.setAttribute('aria-expanded', String(!lang.hidden));
      meer.textContent = t(lang.hidden ? 'leesMeer' : 'leesMinder');
      return;
    }
    const bron = e.target.closest('[data-bron]');
    if (bron) openBron(Number(bron.dataset.bron), bron);
  });

  // Wat het paneel nu toont, om het na een taalwissel opnieuw te tekenen.
  let getoond = null;

  function toon(p, nr, totaal) {
    getoond = () => toon(p, nr, totaal);
    el.style.setProperty('--kaartkleur', KLEUREN[nr % KLEUREN.length]);
    if (!p) {
      bronnen = [];
      const starttekst = (huidigeTaal() === 'en' && el.dataset.starttekstEn) || el.dataset.starttekst;
      el.innerHTML = `<div class="paneel-kop"><p class="label">${t('welkom')}</p>
        <h2>${t('welkomTitel')}</h2></div>
        <div class="paneel-body"><div class="kort">${alinea(starttekst)}</div>
        <p class="hint">${t('hint')}</p></div>`;
      return;
    }
    bronnen = p.bronnen;
    el.innerHTML = `<div class="paneel-kop"><p class="label">${t('punt', nr, totaal)}</p>
      <h2>${esc(veld(p, 'titel'))}</h2></div>
      <div class="paneel-body">
      <div class="kort">${alinea(veld(p, 'tekst_kort'))}</div>
      ${veld(p, 'tekst_lang') ? `<button class="lees-meer" type="button" aria-expanded="false">${t('leesMeer')}</button>
        <div class="lang" hidden>${alinea(veld(p, 'tekst_lang'))}</div>` : ''}
      ${bronnenHtml(bronnen)}
      </div>`;
    el.scrollTop = 0;
  }

  // Popup bij aankomst op een punt: alle informatie in één keer, de film staat stil tot 'Verder varen'.
  const popup = document.getElementById('popup');
  const popupKaart = popup.querySelector('.popup-kaart');
  let naSluiten = null;
  let popupInhoud = null;

  function tekenPopup(p, nr, totaal) {
    popupInhoud = () => tekenPopup(p, nr, totaal);
    bronnen = p.bronnen;
    popupKaart.style.setProperty('--kaartkleur', KLEUREN[nr % KLEUREN.length]);
    popupKaart.innerHTML = `<div class="paneel-kop"><p class="label">${t('punt', nr, totaal)}</p>
      <h2 id="popup-titel">${esc(veld(p, 'titel'))}</h2></div>
      <div class="popup-body">
      <div class="kort">${alinea(veld(p, 'tekst_kort'))}</div>
      ${veld(p, 'tekst_lang') ? `<div class="lang">${alinea(veld(p, 'tekst_lang'))}</div>` : ''}
      ${bronnenHtml(bronnen)}
      <button class="knop knop-verder" type="button" data-verder><span>${t('verder')}</span><svg class="ico"><use href="#i-volgend"/></svg></button>
      </div>`;
  }

  function toonPopup(p, nr, totaal, verder) {
    naSluiten = verder;
    tekenPopup(p, nr, totaal);
    popup.hidden = false;
    popupKaart.scrollTop = 0;
    popup.querySelector('[data-verder]').focus({ preventScroll: true }); // de kop moet in beeld blijven
  }

  function sluitPopup(hervat = true) {
    if (popup.hidden) return;
    popup.hidden = true;
    const verder = naSluiten;
    naSluiten = null;
    if (hervat) verder?.();
  }

  popup.addEventListener('click', (e) => {
    if (e.target === popup || e.target.closest('[data-verder]')) return sluitPopup();
    const bron = e.target.closest('[data-bron]');
    if (bron) openBron(Number(bron.dataset.bron), bron);
  });

  function toonEinde(totaal) {
    getoond = () => toonEinde(totaal);
    bronnen = [];
    el.style.setProperty('--kaartkleur', 'var(--rood)');
    el.innerHTML = `<div class="paneel-kop"><p class="label">${t('aangekomen')}</p>
      <h2>${t('einde')}</h2></div>
      <div class="paneel-body"><p>${t('eindeTekst', totaal)}</p>
      <button class="knop knop-verder" type="button" data-opnieuw><span>${t('nogEens')}</span><svg class="ico"><use href="#i-volgend"/></svg></button></div>`;
    el.scrollTop = 0;
  }

  // Andere taal: paneel, open popup en open lichtbak opnieuw tekenen.
  addEventListener('taalwissel', () => {
    getoond?.();
    if (!popup.hidden) popupInhoud?.();
    if (!lb.hidden) toonBron(huidig);
  });

  return { toon, toonEinde, toonPopup, sluitPopup, sluitBron };
}
