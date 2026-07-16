import { useEffect, useMemo, useState } from 'react'
import { Link } from 'react-router-dom'
import Fuse from 'fuse.js'
import { getFlugtreffen } from '../api.js'
import FlugtreffenKarte from '../components/FlugtreffenKarte.jsx'

export default function FlugtreffenListe() {
  const [treffen, setTreffen] = useState([])
  const [laden, setLaden] = useState(true)
  const [fehler, setFehler] = useState(null)

  // Suche + Filter (clientseitiger State – Aufgabe 4b)
  const [suche, setSuche] = useState('')
  const [region, setRegion] = useState('')
  const [level, setLevel] = useState('')

  useEffect(() => {
    getFlugtreffen()
      .then(setTreffen)
      .catch((e) => setFehler(e.message))
      .finally(() => setLaden(false))
  }, [])

  const regionen = useMemo(
    () => [...new Set(treffen.map((t) => t.region))].sort(),
    [treffen],
  )

  // Fuzzy-Suche über Fuse.js – findet Treffer auch bei Tippfehlern
  // (gleiche Konfiguration wie in der Shop-Suche-Demo).
  const fuse = useMemo(
    () =>
      new Fuse(treffen, {
        keys: ['titel', 'flugspot', 'region', 'beschreibung'],
        threshold: 0.4,
        ignoreLocation: true,
      }),
    [treffen],
  )

  const gefiltert = useMemo(() => {
    const q = suche.trim()
    const basis = q ? fuse.search(q).map((r) => r.item) : treffen
    return basis.filter(
      (t) => (!region || t.region === region) && (!level || t.erfahrungslevel === level),
    )
  }, [treffen, fuse, suche, region, level])

  return (
    <div>
      <div className="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 className="h3 mb-0">
          <i className="bi bi-wind text-primary"></i> Flugtreffen
        </h1>
        <Link to="/flugtreffen/neu" className="btn btn-primary">
          <i className="bi bi-plus-lg"></i> Neues Flugtreffen
        </Link>
      </div>

      <div className="card shadow-sm mb-4">
        <div className="card-body row g-3">
          <div className="col-md-6">
            <label className="form-label">Suche</label>
            <input
              className="form-control"
              placeholder="Titel, Flugspot, Region… (Tippfehler erlaubt)"
              value={suche}
              onChange={(e) => setSuche(e.target.value)}
            />
          </div>
          <div className="col-md-3">
            <label className="form-label">Region</label>
            <select className="form-select" value={region} onChange={(e) => setRegion(e.target.value)}>
              <option value="">Alle Regionen</option>
              {regionen.map((r) => (
                <option key={r} value={r}>{r}</option>
              ))}
            </select>
          </div>
          <div className="col-md-3">
            <label className="form-label">Erfahrungslevel</label>
            <select className="form-select" value={level} onChange={(e) => setLevel(e.target.value)}>
              <option value="">Alle Level</option>
              <option>Anfänger</option>
              <option>Fortgeschritten</option>
              <option>Profi</option>
            </select>
          </div>
        </div>
      </div>

      {laden && <p className="text-muted">Lädt…</p>}
      {fehler && <div className="alert alert-danger">{fehler}</div>}
      {!laden && !fehler && gefiltert.length === 0 && (
        <div className="alert alert-info">Keine Flugtreffen gefunden.</div>
      )}

      <div className="row g-4">
        {gefiltert.map((t) => (
          <FlugtreffenKarte key={t.id} treffen={t} />
        ))}
      </div>
    </div>
  )
}
