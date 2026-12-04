// Geluiden, geen muziek (wens van HUA): water en motor tijdens het varen, een scheepsbel bij aankomst
// en een klikje bij tikken. Alles wordt in de browser gemaakt met Web Audio, dus zonder geluidsbestanden.
let ctx = null;
let aan = true;
let varen = null;

function context() {
  ctx ??= new (window.AudioContext || window.webkitAudioContext)();
  if (ctx.state === 'suspended') ctx.resume();
  return ctx;
}

export const geluidAan = () => aan;

export function zetGeluid(waarde) {
  aan = waarde;
  if (!aan) stopVaren();
}

/** Kort, zacht tikje als bevestiging van een tik. */
export function klik() {
  if (!aan) return;
  const c = context();
  const o = c.createOscillator();
  const g = c.createGain();
  o.type = 'triangle';
  o.frequency.value = 740;
  g.gain.setValueAtTime(0.06, c.currentTime);
  g.gain.exponentialRampToValueAtTime(0.0001, c.currentTime + 0.07);
  o.connect(g).connect(c.destination);
  o.start();
  o.stop(c.currentTime + 0.08);
}

/** Scheepsbel: twee slagen, grondtoon met de boventonen van een klok. */
export function bel() {
  if (!aan) return;
  const c = context();
  for (const slag of [0, 0.5]) {
    [[1, 0.16, 2.4], [2.76, 0.05, 1.6], [5.4, 0.025, 0.9]].forEach(([factor, sterkte, duur]) => {
      const o = c.createOscillator();
      const g = c.createGain();
      const t0 = c.currentTime + slag;
      o.frequency.value = 620 * factor;
      g.gain.setValueAtTime(0.0001, t0);
      g.gain.exponentialRampToValueAtTime(sterkte, t0 + 0.01);
      g.gain.exponentialRampToValueAtTime(0.0001, t0 + duur);
      o.connect(g).connect(c.destination);
      o.start(t0);
      o.stop(t0 + duur + 0.05);
    });
  }
}

/** Kabbelend water en een tuffende motor, zolang de film speelt. */
export function startVaren() {
  if (!aan || varen) return;
  const c = context();

  // Water: ruis door een bandfilter, met langzaam golvend volume.
  const buffer = c.createBuffer(1, c.sampleRate * 2, c.sampleRate);
  const data = buffer.getChannelData(0);
  for (let i = 0; i < data.length; i++) data[i] = Math.random() * 2 - 1;
  const ruis = c.createBufferSource();
  ruis.buffer = buffer;
  ruis.loop = true;
  const filter = c.createBiquadFilter();
  filter.type = 'bandpass';
  filter.frequency.value = 450;
  filter.Q.value = 0.8;
  const water = c.createGain();
  water.gain.value = 0.05;
  const golf = c.createOscillator();
  golf.frequency.value = 0.2;
  const golfDiepte = c.createGain();
  golfDiepte.gain.value = 0.03;
  golf.connect(golfDiepte).connect(water.gain);

  // Motor: lage brom met een tuf-ritme.
  const motor = c.createOscillator();
  motor.type = 'sawtooth';
  motor.frequency.value = 48;
  const motorFilter = c.createBiquadFilter();
  motorFilter.type = 'lowpass';
  motorFilter.frequency.value = 160;
  const motorVolume = c.createGain();
  motorVolume.gain.value = 0.03;
  const tuf = c.createOscillator();
  tuf.frequency.value = 5;
  const tufDiepte = c.createGain();
  tufDiepte.gain.value = 0.02;
  tuf.connect(tufDiepte).connect(motorVolume.gain);

  // Zacht in laten komen.
  const hoofd = c.createGain();
  hoofd.gain.setValueAtTime(0.0001, c.currentTime);
  hoofd.gain.exponentialRampToValueAtTime(1, c.currentTime + 1.2);
  ruis.connect(filter).connect(water).connect(hoofd);
  motor.connect(motorFilter).connect(motorVolume).connect(hoofd);
  hoofd.connect(c.destination);

  const bronnen = [ruis, golf, motor, tuf];
  bronnen.forEach((b) => b.start());
  varen = { hoofd, bronnen };
}

export function stopVaren() {
  if (!varen) return;
  const { hoofd, bronnen } = varen;
  varen = null;
  hoofd.gain.setTargetAtTime(0.0001, ctx.currentTime, 0.25);
  bronnen.forEach((b) => b.stop(ctx.currentTime + 1.5));
}
