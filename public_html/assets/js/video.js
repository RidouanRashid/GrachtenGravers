// Videospeler zonder standaard controls: eigen knoppen en een tijdlijn met de punten.
import { zetGeluid, startVaren, stopVaren } from './geluid.js';
import { t, veld } from './taal.js';

export function initVideo(video, punten, naar) {
  const $ = (id) => document.getElementById(id);
  const speel = $('speel');
  const spoor = document.querySelector('.tijdlijn .spoor');
  const voortgang = spoor.querySelector('.voortgang');
  const stippenEl = document.querySelector('.tijdlijn .stippen');
  const opTijd = [...punten].sort((a, b) => a.tijd_start - b.tijd_start);
  const duur = () => (Number.isFinite(video.duration) && video.duration) || Number(video.dataset.duur) || 1;

  speel.addEventListener('click', () => (video.paused ? video.play().catch(() => {}) : video.pause()));
  const speelLabel = speel.querySelector('span');
  const knopStaat = () => {
    speel.classList.toggle('speelt', !video.paused);
    speelLabel.textContent = t(video.paused ? 'afspelen' : 'pauze');
  };
  video.addEventListener('play', knopStaat);
  // Film laadt niet (bestand weg, geen netwerk): zeg het, de kaart en de verhalen blijven werken.
  video.addEventListener('error', () => {
    const melding = document.createElement('p');
    melding.className = 'video-fout';
    melding.setAttribute('role', 'alert');
    melding.dataset.t = 'filmFout'; // wordt bij een taalwissel meevertaald
    melding.textContent = t('filmFout');
    video.parentElement.append(melding);
  });
  video.addEventListener('pause', knopStaat);

  $('volgend').addEventListener('click', () => {
    const p = opTijd.find((p) => p.tijd_start > video.currentTime + 0.5);
    if (p) naar(p);
  });
  $('vorig').addEventListener('click', () => {
    // Binnen de eerste 2 seconden van een punt ga je naar het punt ervoor, net als bij een muziekspeler.
    const p = opTijd.findLast((p) => p.tijd_start < video.currentTime - 2);
    naar(p ?? { tijd_start: 0 });
  });
  $('opnieuw').addEventListener('click', () => {
    video.currentTime = 0;
    video.play().catch(() => {});
  });

  // Geluid aan/uit: video.muted is de bron; knop, icoon en de geluiden van de boot volgen.
  const geluid = $('geluid');
  geluid.addEventListener('click', () => { video.muted = !video.muted; });
  video.addEventListener('volumechange', () => {
    geluid.classList.toggle('stil', video.muted);
    geluid.setAttribute('aria-pressed', String(!video.muted));
    zetGeluid(!video.muted);
    if (!video.muted && !video.paused) startVaren();
  });
  // Water en motor klinken alleen terwijl de boot vaart.
  video.addEventListener('play', startVaren);
  video.addEventListener('pause', stopVaren);

  // Sneltoetsen op desktop: spatie, pijltjes en m. Alleen als er geen knop of veld de focus heeft.
  addEventListener('keydown', (e) => {
    if (e.target !== document.body || e.ctrlKey || e.metaKey || e.altKey) return;
    if (!$('lichtbak').hidden || !$('start').hidden || !$('popup').hidden || !$('intro').hidden) return;
    const knop = { ' ': speel, ArrowRight: $('volgend'), ArrowLeft: $('vorig'), m: geluid }[e.key];
    if (knop) { e.preventDefault(); knop.click(); }
  });

  // Stippen op de tijdlijn, genummerd zoals op de kaart.
  const stippen = new Map();
  function tekenStippen() {
    stippenEl.replaceChildren();
    punten.forEach((p, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'stip';
      b.style.left = `${(p.tijd_start / duur()) * 100}%`;
      b.textContent = i + 1;
      b.setAttribute('aria-label', t('vaarNaar', veld(p, 'titel')));
      b.addEventListener('click', () => naar(p));
      stippenEl.append(b);
      stippen.set(p.id, b);
    });
  }
  tekenStippen();
  video.addEventListener('loadedmetadata', tekenStippen);

  // Tikken en slepen over de tijdlijn verplaatst video en boot samen.
  const zoek = (e) => {
    const r = spoor.getBoundingClientRect();
    video.currentTime = Math.min(1, Math.max(0, (e.clientX - r.left) / r.width)) * duur();
  };
  spoor.addEventListener('pointerdown', (e) => { spoor.setPointerCapture(e.pointerId); zoek(e); });
  spoor.addEventListener('pointermove', (e) => { if (spoor.hasPointerCapture(e.pointerId)) zoek(e); });
  spoor.addEventListener('keydown', (e) => {
    const stap = { ArrowLeft: -5, ArrowRight: 5 }[e.key];
    if (stap) { e.preventDefault(); video.currentTime = Math.min(duur(), Math.max(0, video.currentTime + stap)); }
  });

  addEventListener('taalwissel', () => { knopStaat(); tekenStippen(); });

  return {
    voortgang(tijd) {
      const pct = Math.min(100, (tijd / duur()) * 100);
      voortgang.style.width = `${pct}%`;
      spoor.setAttribute('aria-valuenow', Math.round(pct));
    },
    markeer(id) {
      stippen.forEach((b, k) => b.classList.toggle('actief', k === id));
    },
  };
}
