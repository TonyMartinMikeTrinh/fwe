// Open-Meteo-Flugwetter für Gleitschirmflieger – kostenlos, kein API-Key.
// Nur Vorhersage (~16 Tage): Termine außerhalb des Fensters liefern null
// (-> Komponente zeigt "keine Vorhersage"). Doku: https://open-meteo.com/en/docs

const API = 'https://api.open-meteo.com/v1/forecast'

// ponytail: einfache Sicherheits-Heuristik. Böen und Regen sind für den
// Gleitschirm die K.-o.-Kriterien; Schwellen (km/h, mm) bei Bedarf kalibrieren.
export function bewerten({ boeen, regen }) {
  if (regen >= 0.5 || boeen > 35) return 'ungeeignet'
  if (boeen > 25 || regen > 0) return 'bedingt'
  return 'gut'
}

// Index der zum Termin passenden Stunde in der Open-Meteo-Zeitreihe.
export function stundeIndex(zeiten, datum, uhrzeit) {
  const hhmm = String(uhrzeit).slice(0, 5)
  let i = zeiten.indexOf(`${datum}T${hhmm}`)
  if (i === -1) i = zeiten.indexOf(`${datum}T${hhmm.slice(0, 2)}:00`) // krumme Zeit -> volle Stunde
  return i
}

const cache = new Map() // key -> Promise, dedupt gleiche Spots/Termine (auch in-flight)

export function flugwetter(pos, datum, uhrzeit) {
  const key = `${pos.lat},${pos.lng},${datum},${uhrzeit}`
  if (!cache.has(key)) {
    cache.set(key, holen(pos, datum, uhrzeit).catch((e) => { cache.delete(key); throw e }))
  }
  return cache.get(key)
}

async function holen(pos, datum, uhrzeit) {
  const params = new URLSearchParams({
    latitude: pos.lat,
    longitude: pos.lng,
    hourly: 'temperature_2m,precipitation,cloud_cover,wind_speed_10m,wind_direction_10m,wind_gusts_10m',
    start_date: datum,
    end_date: datum,
    timezone: 'auto',
  })
  const res = await fetch(`${API}?${params}`)
  if (!res.ok) return null // z. B. Termin außerhalb des Vorhersagefensters
  const daten = await res.json()
  const h = daten?.hourly
  const i = h?.time ? stundeIndex(h.time, datum, uhrzeit) : -1
  if (i === -1) return null

  const wind = Math.round(h.wind_speed_10m[i])
  const boeen = Math.round(h.wind_gusts_10m[i])
  const regen = h.precipitation[i] ?? 0
  return {
    stufe: bewerten({ boeen, regen }),
    // Werte zur Flugzeit (für Badge + Kennzahlen)
    wind,
    boeen,
    regen,
    temp: Math.round(h.temperature_2m[i]),
    wolken: Math.round(h.cloud_cover[i]),
    richtung: Math.round(h.wind_direction_10m[i]),
    index: i,
    // vollständiger Tagesverlauf (für die Diagramme)
    stunden: {
      zeit: h.time,
      temp: h.temperature_2m,
      regen: h.precipitation,
      wolken: h.cloud_cover,
      wind: h.wind_speed_10m,
      boeen: h.wind_gusts_10m,
    },
  }
}
