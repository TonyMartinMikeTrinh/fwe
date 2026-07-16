import { useEffect, useState } from 'react'
import {
  aktiviereUi,
  generateUi,
  getServices,
  getUiVerlauf,
  resetUiConfig,
  saveUiConfig,
} from '../api.js'

// "2026-07-16 14:30:00" / "…T…" -> "2026-07-16 14:30"
function zeit(ts) {
  return ts ? String(ts).replace('T', ' ').slice(0, 16) : ''
}

/**
 * Anpassungs-Modus: ein globaler Prompt für die GESAMTE App. Gemini generiert
 * Navigation + Seiten, die serverseitig gespeichert und geräteübergreifend
 * aktiv werden. Fehler/kein Gemini → die Standard-UI bleibt aktiv (Fallback).
 *
 * Zusätzlich: der Verlauf früher generierter Oberflächen (aus der DB) lässt sich
 * auswählen und wieder aktivieren → App wechselt in den Sandbox-/KI-Modus damit.
 */
export default function AnpassenPage({ onConfigChange }) {
  const [services, setServices] = useState([])
  const [prompt, setPrompt] = useState('')
  const [status, setStatus] = useState({ laedt: false, fehler: null, ok: null })
  const [verlauf, setVerlauf] = useState([])

  const ladeVerlauf = () =>
    getUiVerlauf()
      .then((v) => Array.isArray(v) && setVerlauf(v))
      .catch(() => {})

  useEffect(() => {
    let aktiv = true
    getServices()
      .then((s) => aktiv && Array.isArray(s) && setServices(s))
      .catch(() => {})
    getUiVerlauf()
      .then((v) => aktiv && Array.isArray(v) && setVerlauf(v))
      .catch(() => {})
    return () => {
      aktiv = false
    }
  }, [])

  const generieren = async (e) => {
    e.preventDefault()
    setStatus({ laedt: true, fehler: null, ok: null })
    try {
      const config = await generateUi(prompt)
      await saveUiConfig(config)
      setStatus({ laedt: false, fehler: null, ok: 'UI generiert und aktiviert.' })
      ladeVerlauf()
      onConfigChange?.()
    } catch (err) {
      setStatus({ laedt: false, fehler: err.message, ok: null })
    }
  }

  const zuruecksetzen = async () => {
    setStatus({ laedt: true, fehler: null, ok: null })
    try {
      await resetUiConfig()
      setStatus({ laedt: false, fehler: null, ok: 'Auf Standard-UI zurückgesetzt.' })
      ladeVerlauf()
      onConfigChange?.()
    } catch (err) {
      setStatus({ laedt: false, fehler: err.message, ok: null })
    }
  }

  const aktivieren = async (id) => {
    setStatus({ laedt: true, fehler: null, ok: null })
    try {
      await aktiviereUi(id)
      setStatus({ laedt: false, fehler: null, ok: 'Frühere Oberfläche aktiviert (Sandbox-Modus).' })
      ladeVerlauf()
      onConfigChange?.()
    } catch (err) {
      setStatus({ laedt: false, fehler: err.message, ok: null })
    }
  }

  return (
    <div className="row g-4">
      <div className="col-lg-7">
        <h1 className="h3 mb-3">KI-Anpassung</h1>
        <p className="text-muted">
          Beschreibe, wie die gesamte Oberfläche aussehen soll. Gemini generiert
          Navigation und Seiten (HTML/CSS/JS), die geräteübergreifend gespeichert
          werden. Jede generierte Seite läuft isoliert in einer Sandbox.
        </p>
        <form onSubmit={generieren}>
          <textarea
            className="form-control mb-3"
            rows={5}
            value={prompt}
            onChange={(e) => setPrompt(e.target.value)}
            placeholder="z. B. Eine moderne Startseite mit Kartenliste aller Flugtreffen, eine Seite mit dem Gruppenchat und eine dunkle Farbwelt …"
            required
          />
          <div className="d-flex flex-wrap gap-2">
            <button className="btn btn-primary" disabled={status.laedt}>
              {status.laedt ? 'Generiere…' : 'UI generieren'}
            </button>
            <button
              type="button"
              className="btn btn-outline-secondary"
              onClick={zuruecksetzen}
              disabled={status.laedt}
            >
              Standard-UI wiederherstellen
            </button>
          </div>
        </form>

        {status.fehler && (
          <div className="alert alert-danger mt-3">
            {status.fehler}
            <br />
            <small>Die Standard-UI bleibt aktiv.</small>
          </div>
        )}
        {status.ok && <div className="alert alert-success mt-3">{status.ok}</div>}
      </div>

      <div className="col-lg-5">
        <h2 className="h6 text-uppercase text-muted">Verfügbare Datenquellen</h2>
        <ul className="list-group">
          {services.map((s) => (
            <li className="list-group-item" key={s.service}>
              <code>{s.endpoint}</code>
              <div className="small text-muted">{s.beschreibung}</div>
            </li>
          ))}
          {services.length === 0 && (
            <li className="list-group-item text-muted">Keine Services geladen.</li>
          )}
        </ul>
      </div>

      {/* Sandbox-Modus: frühere Oberflächen aus der DB auswählen und aktivieren. */}
      <div className="col-12">
        <hr className="my-2" />
        <h2 className="h5 mb-1">
          <i className="bi bi-window-stack text-primary"></i> Sandbox-Modus – frühere Oberflächen
        </h2>
        <p className="text-muted small">
          Wähle eine früher generierte UI aus. Beim Aktivieren wechselt die App in
          den KI-/Sandbox-Modus mit genau dieser Oberfläche.
        </p>

        {verlauf.length === 0 ? (
          <p className="text-muted">Noch keine gespeicherten Oberflächen.</p>
        ) : (
          <div className="list-group">
            {verlauf.map((v) => (
              <div
                key={v.id}
                className="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2"
              >
                <div>
                  <span className="fw-semibold">
                    {v.titel && v.titel.length ? v.titel.join(' · ') : `UI #${v.id}`}
                  </span>
                  {v.is_active && <span className="badge bg-success ms-2">aktiv</span>}
                  <div className="small text-muted">
                    #{v.id} · {v.seiten} Seite(n) · {zeit(v.created_at)}
                  </div>
                </div>
                <button
                  className="btn btn-sm btn-outline-primary"
                  onClick={() => aktivieren(v.id)}
                  disabled={status.laedt || v.is_active}
                >
                  {v.is_active ? 'Aktiv' : 'In Sandbox öffnen'}
                </button>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}
