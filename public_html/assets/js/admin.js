// CMS-hulp: huidige videotijd invullen, positie kiezen op de kaart, bevestigen bij verwijderen.
document.addEventListener('click', (e) => {
  const video = document.getElementById('cms-video');
  const tijdKnop = e.target.closest('[data-huidige-tijd]');
  if (tijdKnop && video) document.getElementById(tijdKnop.dataset.huidigeTijd).value = video.currentTime.toFixed(2);
  const speelKnop = e.target.closest('[data-speel-vanaf]');
  if (speelKnop && video) {
    const t = Number(String(document.getElementById(speelKnop.dataset.speelVanaf).value).replace(',', '.'));
    if (Number.isFinite(t)) { video.currentTime = t; video.play().catch(() => {}); }
  }
  const duurKnop = e.target.closest('[data-video-duur]');
  if (duurKnop && video && Number.isFinite(video.duration)) document.getElementById(duurKnop.dataset.videoDuur).value = video.duration.toFixed(2);
});

document.addEventListener('submit', (e) => {
  const vraag = e.target.dataset.bevestig;
  if (vraag && !confirm(vraag)) e.preventDefault();
});

for (const el of document.querySelectorAll('[data-kaart]')) {
  const lat = document.getElementById(el.dataset.lat);
  const lng = document.getElementById(el.dataset.lng);
  const route = JSON.parse(el.dataset.route || '[]').map((r) => [Number(r.lat), Number(r.lng)]);
  const map = L.map(el).setView(lat.value ? [lat.value, lng.value] : route[0] ?? [52.0904, 5.1204], 18);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OpenStreetMap-bijdragers', referrerPolicy: 'strict-origin-when-cross-origin' }).addTo(map);
  if (route.length) L.polyline(route, { color: '#247065', weight: 4, opacity: 0.7 }).addTo(map);
  const marker = L.marker([0, 0]);
  const zet = () => { if (lat.value && lng.value) marker.setLatLng([lat.value, lng.value]).addTo(map); };
  zet();
  map.on('click', (e) => {
    lat.value = e.latlng.lat.toFixed(6);
    lng.value = e.latlng.lng.toFixed(6);
    zet();
  });
  lat.addEventListener('change', zet);
  lng.addEventListener('change', zet);
}
