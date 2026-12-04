// Leaflet-kaart met de route, de boot en de punten.
import { t, veld } from './taal.js';

const BOOT = `<svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="22" fill="#494370" stroke="#fff" stroke-width="3"/>
<path d="M11 27h26l-4 8H15z" fill="#fff"/><path d="M23 10v15H13z" fill="#d72f19"/><path d="M25 13v12h9z" fill="#fff"/></svg>`;

export function initKaart(el, route, punten, opTik) {
  const L = window.L;
  // Zoomen met de knoppen of door te knijpen (rond het midden, zodat de kaart de boot blijft volgen).
  // Geen dubbeltik of scrollwiel: op het digibord leidt dat tot per-ongeluk-zoomen.
  const map = L.map(el, {
    zoomControl: false, touchZoom: 'center', bounceAtZoomLimits: false, doubleClickZoom: false, scrollWheelZoom: false, boxZoom: false,
  });
  L.control.zoom({ position: 'bottomright', zoomInTitle: 'Inzoomen', zoomOutTitle: 'Uitzoomen' }).addTo(map);
  map.attributionControl.setPrefix(false); // geen links: in kioskmodus kun je niet terug naar de site
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19, attribution: '© OpenStreetMap-bijdragers',
    referrerPolicy: 'strict-origin-when-cross-origin', // OSM eist een Referer, ook als de server een strengere policy zet
  }).addTo(map);

  const lijn = route.map((r) => [r.lat, r.lng]);
  if (lijn.length) L.polyline(lijn, { color: '#247065', weight: 5, opacity: 0.7, dashArray: '1 10', lineCap: 'round' }).addTo(map);
  const gevaren = L.polyline([], { color: '#d72f19', weight: 6, opacity: 0.9, interactive: false }).addTo(map);
  map.setView(lijn[0] ?? [52.0904, 5.1204], 18);

  const markers = new Map();
  punten.forEach((p, i) => {
    const m = L.marker([p.lat, p.lng], {
      icon: L.divIcon({ className: 'punt-marker', html: `<span>${i + 1}</span>`, iconSize: [64, 64] }),
      title: p.titel, alt: p.titel, riseOnHover: false,
    }).addTo(map);
    m.on('click', () => opTik(p));
    m.getElement()?.setAttribute('aria-label', t('vaarNaar', veld(p, 'titel')));
    markers.set(p.id, m);
  });

  const boot = L.marker(lijn[0] ?? map.getCenter(), {
    icon: L.divIcon({ className: 'boot', html: BOOT, iconSize: [52, 52] }),
    interactive: false, keyboard: false, zIndexOffset: 1000,
  }).addTo(map);
  boot.getElement()?.setAttribute('aria-hidden', 'true'); // decoratief: de positie staat ook in het paneel

  // Andere taal: namen van de markers en de zoomknoppen meevertalen.
  addEventListener('taalwissel', () => {
    punten.forEach((p) => {
      const m = markers.get(p.id)?.getElement();
      m?.setAttribute('aria-label', t('vaarNaar', veld(p, 'titel')));
      m?.setAttribute('title', veld(p, 'titel'));
    });
    for (const [klasse, sleutel] of [['in', 'inzoomen'], ['out', 'uitzoomen']]) {
      const a = el.querySelector(`.leaflet-control-zoom-${klasse}`);
      a?.setAttribute('title', t(sleutel));
      a?.setAttribute('aria-label', t(sleutel));
    }
  });

  // De kaart volgt de boot, behalve kort nadat iemand de kaart zelf versleept.
  let volgVanaf = 0;
  let laatste = '';
  map.on('dragstart', () => { volgVanaf = Date.now() + 8000; });

  return {
    zetBoot(pos, t) {
      const sleutel = pos.join();
      if (sleutel !== laatste) {
        laatste = sleutel;
        boot.setLatLng(pos);
        // Afgelegde stuk: alle ijkpunten tot nu, plus waar de boot nu is.
        gevaren.setLatLngs([...route.filter((r) => r.tijd < t).map((r) => [r.lat, r.lng]), pos]);
      }
      // Marge van ~1 meter, zodat een stilstaande boot de kaart niet elke frame opnieuw tekent.
      if (Date.now() > volgVanaf && !map.getCenter().equals(pos, 1e-5)) map.panTo(pos, { animate: false });
    },
    markeer(id) {
      markers.forEach((m, k) => m.getElement()?.classList.toggle('actief', k === id));
    },
  };
}
