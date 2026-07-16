import { useEffect, useState } from 'react'
import { getPersonen, createPerson, updatePerson, deletePerson } from '../api.js'

const LEER = { id: null, vorname: '', name: '', strasse: '', plz: '', ort: '', username: '' }

export default function PersonenVerwaltung() {
  const [personen, setPersonen] = useState([])
  const [gesamt, setGesamt] = useState(0)
  const [proSeite, setProSeite] = useState(20)
  const [seite, setSeite] = useState(1)
  const [sucheInput, setSucheInput] = useState('')
  const [suche, setSuche] = useState('')
  const [geladen, setGeladen] = useState(false)
  const [fehler, setFehler] = useState(null)
  const [tick, setTick] = useState(0) // erhöhen -> neu laden
  const [form, setForm] = useState(LEER)

  const bearbeitet = form.id !== null
  const seiten = Math.max(1, Math.ceil(gesamt / proSeite))

  // Suche entprellen (300 ms) und dabei auf Seite 1 zurück.
  useEffect(() => {
    const t = setTimeout(() => {
      setSuche(sucheInput)
      setSeite(1)
    }, 300)
    return () => clearTimeout(t)
  }, [sucheInput])

  // Personen laden (State wird nur in den async-Callbacks gesetzt).
  useEffect(() => {
    let aktiv = true
    getPersonen(suche, seite)
      .then((r) => {
        if (!aktiv) return
        setPersonen(r.daten)
        setGesamt(r.gesamt)
        setProSeite(r.proSeite)
        setFehler(null)
        setGeladen(true)
      })
      .catch((e) => { if (aktiv) setFehler(e.message) })
    return () => { aktiv = false }
  }, [suche, seite, tick])

  const neuLaden = () => setTick((t) => t + 1)
  const feld = (k) => (e) => setForm((f) => ({ ...f, [k]: e.target.value }))

  async function speichern(e) {
    e.preventDefault()
    setFehler(null)
    try {
      if (bearbeitet) await updatePerson(form.id, form)
      else await createPerson(form)
      setForm(LEER)
      neuLaden()
    } catch (err) {
      setFehler(err.message)
    }
  }

  function bearbeiten(p) {
    setForm({ ...p })
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }

  async function loeschen(p) {
    if (!window.confirm(`Person „${p.vorname} ${p.name}" wirklich löschen?`)) return
    setFehler(null)
    try {
      await deletePerson(p.id)
      if (form.id === p.id) setForm(LEER)
      neuLaden()
    } catch (err) {
      setFehler(err.message)
    }
  }

  return (
    <section>
      <h2 className="h5 mb-3"><i className="bi bi-people-fill text-primary"></i> Personen verwalten</h2>

      {fehler && <div className="alert alert-danger py-2">{fehler}</div>}

      {/* Formular: Neu / Bearbeiten */}
      <form onSubmit={speichern} className="card shadow-sm mb-4">
        <div className="card-header bg-white fw-semibold">
          {bearbeitet ? <><i className="bi bi-pencil"></i> Person #{form.id} bearbeiten</> : <><i className="bi bi-plus-lg"></i> Neue Person</>}
        </div>
        <div className="card-body row g-2">
          <div className="col-sm-6 col-lg-3">
            <label className="form-label">Vorname</label>
            <input className="form-control" value={form.vorname} onChange={feld('vorname')} maxLength={15} />
          </div>
          <div className="col-sm-6 col-lg-3">
            <label className="form-label">Name</label>
            <input className="form-control" value={form.name} onChange={feld('name')} maxLength={20} />
          </div>
          <div className="col-sm-6 col-lg-3">
            <label className="form-label">Straße</label>
            <input className="form-control" value={form.strasse} onChange={feld('strasse')} maxLength={40} />
          </div>
          <div className="col-sm-3 col-lg-2">
            <label className="form-label">PLZ</label>
            <input className="form-control" value={form.plz} onChange={feld('plz')} maxLength={5} />
          </div>
          <div className="col-sm-3 col-lg-1">
            <label className="form-label">Ort</label>
            <input className="form-control" value={form.ort} onChange={feld('ort')} maxLength={32} />
          </div>
          <div className="col-sm-6 col-lg-3">
            <label className="form-label">Username *</label>
            <input className="form-control" value={form.username} onChange={feld('username')} maxLength={40} required />
          </div>
          <div className="col-12 d-flex gap-2 mt-2">
            <button type="submit" className="btn btn-primary">
              <i className="bi bi-save"></i> {bearbeitet ? 'Speichern' : 'Anlegen'}
            </button>
            {bearbeitet && (
              <button type="button" className="btn btn-outline-secondary" onClick={() => setForm(LEER)}>
                Abbrechen
              </button>
            )}
          </div>
        </div>
      </form>

      {/* Suche */}
      <div className="input-group mb-3">
        <span className="input-group-text"><i className="bi bi-search"></i></span>
        <input
          className="form-control"
          placeholder="Suche nach Vorname, Name, Ort oder Username…"
          value={sucheInput}
          onChange={(e) => setSucheInput(e.target.value)}
        />
      </div>

      {/* Tabelle */}
      <div className="table-responsive">
        <table className="table table-sm table-hover align-middle">
          <thead className="table-light">
            <tr>
              <th>ID</th><th>Vorname</th><th>Name</th><th>Straße</th><th>PLZ</th><th>Ort</th><th>Username</th><th className="text-end">Aktionen</th>
            </tr>
          </thead>
          <tbody>
            {geladen && personen.length === 0 && (
              <tr><td colSpan="8" className="text-center text-muted">Keine Personen gefunden.</td></tr>
            )}
            {personen.map((p) => (
              <tr key={p.id}>
                <td>{p.id}</td>
                <td>{p.vorname}</td>
                <td>{p.name}</td>
                <td>{p.strasse}</td>
                <td>{p.plz}</td>
                <td>{p.ort}</td>
                <td>{p.username}</td>
                <td className="text-end text-nowrap">
                  <button className="btn btn-sm btn-outline-primary me-1" onClick={() => bearbeiten(p)} title="Bearbeiten">
                    <i className="bi bi-pencil"></i>
                  </button>
                  <button className="btn btn-sm btn-outline-danger" onClick={() => loeschen(p)} title="Löschen">
                    <i className="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {/* Pagination */}
      <div className="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span className="text-muted small">
          {gesamt} Personen · Seite {seite} von {seiten}
        </span>
        <div className="btn-group">
          <button className="btn btn-outline-secondary btn-sm" disabled={seite <= 1} onClick={() => setSeite((s) => s - 1)}>
            <i className="bi bi-chevron-left"></i> Zurück
          </button>
          <button className="btn btn-outline-secondary btn-sm" disabled={seite >= seiten} onClick={() => setSeite((s) => s + 1)}>
            Weiter <i className="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>
    </section>
  )
}
