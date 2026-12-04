// Zelftest voor de rekenregels van sync.js. Draaien: node tests/sync.test.mjs
import assert from 'node:assert/strict';
import { positieOp, actiefPunt } from '../public_html/assets/js/sync.js';

const route = [
  { tijd: 10, lat: 52.0, lng: 5.0 },
  { tijd: 20, lat: 52.1, lng: 5.2 },
  { tijd: 20, lat: 52.1, lng: 5.2 }, // dubbel ijkpunt mag geen deling door nul geven
  { tijd: 40, lat: 52.3, lng: 5.2 },
];

assert.deepEqual(positieOp([], 5), null);
assert.deepEqual(positieOp(route, 0), [52.0, 5.0], 'voor het eerste ijkpunt: beginpositie');
assert.deepEqual(positieOp(route, 99), [52.3, 5.2], 'na het laatste ijkpunt: eindpositie');
const [lat, lng] = positieOp(route, 15);
assert.ok(Math.abs(lat - 52.05) < 1e-9 && Math.abs(lng - 5.1) < 1e-9, 'halverwege A en B');
const [lat2] = positieOp(route, 30);
assert.ok(Math.abs(lat2 - 52.2) < 1e-9, 'halverwege na dubbel ijkpunt');

const punten = [{ id: 1, tijd_start: 5, tijd_eind: 18.5 }, { id: 2, tijd_start: 18.5, tijd_eind: 30 }];
assert.equal(actiefPunt(punten, 4), null);
assert.equal(actiefPunt(punten, 5).id, 1, 'start telt mee');
assert.equal(actiefPunt(punten, 18.5).id, 2, 'eind telt niet mee');
assert.equal(actiefPunt(punten, 30), null);

console.log('sync.js: alle tests geslaagd');
