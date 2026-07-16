// Runnable check, kein Framework: node src/data/flugwetter.selfcheck.mjs
import assert from 'node:assert/strict'
import { bewerten, stundeIndex } from './flugwetter.js'

// Bewertungs-Heuristik
assert.equal(bewerten({ boeen: 15, regen: 0 }), 'gut')
assert.equal(bewerten({ boeen: 28, regen: 0 }), 'bedingt')    // Böen 25–35
assert.equal(bewerten({ boeen: 10, regen: 0.2 }), 'bedingt')  // leichter Regen
assert.equal(bewerten({ boeen: 40, regen: 0 }), 'ungeeignet') // zu böig
assert.equal(bewerten({ boeen: 5, regen: 1 }), 'ungeeignet')  // Regen

// Stunden-Matching in der Open-Meteo-Zeitreihe
const zeiten = ['2026-07-12T07:00', '2026-07-12T08:00', '2026-07-12T09:00']
assert.equal(stundeIndex(zeiten, '2026-07-12', '08:00:00'), 1) // HH:MM:SS -> HH:MM
assert.equal(stundeIndex(zeiten, '2026-07-12', '08:30'), 1)    // krumme Zeit -> volle Stunde
assert.equal(stundeIndex(zeiten, '2026-07-12', '11:00'), -1)   // nicht im Fenster

console.log('flugwetter self-check ok')
