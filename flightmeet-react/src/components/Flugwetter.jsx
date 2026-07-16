import { useEffect, useState } from 'react'
import { koordinaten } from '../data/fluggebiete.js'
import { flugwetter } from '../data/flugwetter.js'

// Zeigt die Gleitschirm-Tüchtigkeit für ein Flugtreffen (Open-Meteo).
// detail=false -> kompaktes Badge (Karte); detail=true -> Wind/Böen/Regen.

const STUFE = {
  gut:        { farbe: 'success', icon: 'bi-emoji-smile',          text: 'Gute Flugbedingungen' },
  bedingt:    { farbe: 'warning', icon: 'bi-emoji-neutral',        text: 'Bedingt fliegbar' },
  ungeeignet: { farbe: 'danger',  icon: 'bi-cloud-lightning-rain', text: 'Nicht fliegbar' },
}

export default function Flugwetter({ treffen, detail = false }) {
  const [wetter, setWetter] = useState(null)
  const [status, setStatus] = useState('laden') // laden | ok | keine

  useEffect(() => {
    let aktiv = true
    flugwetter(koordinaten(treffen.flugspot, treffen.region), treffen.datum, treffen.uhrzeit)
      .then((w) => {
        if (!aktiv) return
        setWetter(w)
        setStatus(w ? 'ok' : 'keine')
      })
      .catch(() => { if (aktiv) setStatus('keine') })
    return () => { aktiv = false }
  }, [treffen.flugspot, treffen.region, treffen.datum, treffen.uhrzeit])

  if (status === 'laden') {
    return (
      <span className="badge text-bg-light text-muted">
        <span className="spinner-border spinner-border-sm me-1" style={{ width: '.7rem', height: '.7rem' }}></span>
        Flugwetter…
      </span>
    )
  }
  if (status === 'keine') {
    return (
      <span className="badge text-bg-light text-muted" title="Für diesen Termin liegt keine Vorhersage vor (max. 16 Tage).">
        <i className="bi bi-cloud-slash"></i> Keine Vorhersage
      </span>
    )
  }

  const s = STUFE[wetter.stufe]
  if (!detail) {
    return (
      <span
        className={`badge text-bg-${s.farbe}`}
        title={`Wind ${wetter.wind} km/h · Böen ${wetter.boeen} km/h · Regen ${wetter.regen} mm`}
      >
        <i className={`bi ${s.icon}`}></i> {s.text}
      </span>
    )
  }

  return (
    <div>
      <span className={`badge text-bg-${s.farbe} mb-2`}>
        <i className={`bi ${s.icon}`}></i> {s.text}
      </span>
      <div className="d-flex justify-content-between small">
        <span><i className="bi bi-wind"></i> Wind</span><strong>{wetter.wind} km/h</strong>
      </div>
      <div className="d-flex justify-content-between small">
        <span><i className="bi bi-tornado"></i> Böen</span><strong>{wetter.boeen} km/h</strong>
      </div>
      <div className="d-flex justify-content-between small">
        <span><i className="bi bi-cloud-rain"></i> Niederschlag</span><strong>{wetter.regen} mm</strong>
      </div>
    </div>
  )
}
