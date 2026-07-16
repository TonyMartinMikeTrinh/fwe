// Geo-Koordinaten der Fluggebiete für die Leaflet-Karte.
//
// Die Flugtreffen-API liefert (noch) keine Koordinaten, daher schlagen wir sie
// hier clientseitig nach: zuerst exakt über den Flugspot-Namen, sonst grob über
// den Regions-Mittelpunkt. So funktioniert die Karte auch für neu angelegte
// Treffen, ohne dass das Backend/die DB geändert werden muss.

// Bekannte Flugspots (Demo-Daten) → exakte Position.
export const SPOTS = {
  Hochfelln:   { lat: 47.7558, lng: 12.6056 },
  Tegelberg:   { lat: 47.5594, lng: 10.7480 },
  Wasserkuppe: { lat: 50.4983, lng: 9.9436 },
  Elfer:       { lat: 47.1042, lng: 11.3206 },
  'Rotes Kliff': { lat: 54.9560, lng: 8.3430 },
}

// Regions-Mittelpunkte als Fallback für unbekannte Flugspots.
export const REGIONEN = {
  Chiemgau: { lat: 47.85, lng: 12.45 },
  Allgäu:   { lat: 47.55, lng: 10.30 },
  Rhön:     { lat: 50.45, lng: 9.95 },
  Tirol:    { lat: 47.25, lng: 11.40 },
  Nordsee:  { lat: 54.50, lng: 8.50 },
}

// Mittelpunkt Deutschland/Alpenraum als letzter Fallback.
const STANDARD = { lat: 48.5, lng: 10.5 }

/**
 * Liefert die Koordinaten für ein Flugtreffen.
 * @returns {{lat:number, lng:number, exakt:boolean}}
 */
export function koordinaten(flugspot, region) {
  if (flugspot && SPOTS[flugspot]) {
    return { ...SPOTS[flugspot], exakt: true }
  }
  if (region && REGIONEN[region]) {
    return { ...REGIONEN[region], exakt: false }
  }
  return { ...STANDARD, exakt: false }
}
