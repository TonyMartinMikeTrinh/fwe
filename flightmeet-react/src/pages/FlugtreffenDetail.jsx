import { useEffect, useState } from 'react'
import { useParams, Link } from 'react-router-dom'
import { MapContainer, TileLayer, CircleMarker, Popup } from 'react-leaflet'
import 'leaflet/dist/leaflet.css'
import { getFlugtreffenDetail, teilnehmen, absagen } from '../api.js'
import { useUser } from '../context/UserContext.jsx'
import { koordinaten } from '../data/fluggebiete.js'
import { formatDatum, formatUhrzeit } from '../utils/format.js'
import Flugwetter from '../components/Flugwetter.jsx'
import FlugwetterDetails from '../components/FlugwetterDetails.jsx'

const levelFarbe = {
  Anfänger: 'success',
  Fortgeschritten: 'warning',
  Profi: 'danger',
}

export default function FlugtreffenDetail() {
  const { id } = useParams()
  const { pilotName } = useUser()
  const [treffen, setTreffen] = useState(null)
  const [laden, setLaden] = useState(true)
  const [fehler, setFehler] = useState(null)
  const [meldung, setMeldung] = useState(null)
  const [busy, setBusy] = useState(false)
  const [wetterDetails, setWetterDetails] = useState(false)

  useEffect(() => {
    getFlugtreffenDetail(id)
      .then((d) => {
        setTreffen(d)
        setFehler(null)
        setMeldung(null)
      })
      .catch((e) => setFehler(e.message))
      .finally(() => setLaden(false))
  }, [id])

  if (laden) return <p className="text-muted">Lädt…</p>
  if (fehler && !treffen) return <div className="alert alert-danger">{fehler}</div>
  if (!treffen) return null

  const teilnehmerListe = treffen.teilnehmer || []
  const nimmtTeil = teilnehmerListe.includes(pilotName)
  const voll = treffen.voll || treffen.status === 'voll'
  const freiePlaetze = Math.max(0, treffen.max_teilnehmer - treffen.teilnehmer_anzahl)
  const pos = koordinaten(treffen.flugspot, treffen.region)

  async function handleTeilnahme() {
    setBusy(true)
    setMeldung(null)
    setFehler(null)
    try {
      const aktualisiert = nimmtTeil
        ? await absagen(id, pilotName)
        : await teilnehmen(id, pilotName)
      setTreffen(aktualisiert)
      setMeldung(
        nimmtTeil ? 'Teilnahme zurückgenommen.' : 'Erfolgreich angemeldet — guten Flug!',
      )
    } catch (e) {
      setFehler(e.message)
    } finally {
      setBusy(false)
    }
  }

  // Teilnehmerliste als PDF – pdf-lib wird erst beim Klick nachgeladen,
  // damit die Bibliothek nicht im Seiten-Chunk landet.
  async function teilnehmerPdf() {
    setFehler(null)
    try {
      const { PDFDocument, StandardFonts, rgb } = await import('pdf-lib')
      const doc = await PDFDocument.create()
      const page = doc.addPage([595, 842]) // A4 (Punkte)
      const font = await doc.embedFont(StandardFonts.Helvetica)
      const fett = await doc.embedFont(StandardFonts.HelveticaBold)
      const blau = rgb(0.05, 0.43, 0.99)
      let y = 790

      const text = (s, x, size = 11, f = font, color = rgb(0, 0, 0)) =>
        page.drawText(String(s), { x, y, size, font: f, color })

      text('FlightMeet – Teilnehmerliste', 50, 20, fett, blau)
      y -= 32
      text(treffen.titel, 50, 14, fett)
      y -= 20
      text(`${treffen.flugspot} · ${treffen.region}`, 50)
      y -= 18
      text(`${formatDatum(treffen.datum)} um ${formatUhrzeit(treffen.uhrzeit)} Uhr`, 50)
      y -= 10
      page.drawLine({ start: { x: 50, y }, end: { x: 545, y }, thickness: 1, color: blau })
      y -= 24
      text(`Angemeldet: ${teilnehmerListe.length} / ${treffen.max_teilnehmer}`, 50, 11, fett)
      teilnehmerListe.forEach((name, i) => {
        y -= 20
        text(`${i + 1}. ${name}`, 60)
      })

      const bytes = await doc.save()
      const url = URL.createObjectURL(new Blob([bytes], { type: 'application/pdf' }))
      const a = document.createElement('a')
      a.href = url
      a.download = `flightmeet-teilnehmer-${treffen.id}.pdf`
      a.click()
      URL.revokeObjectURL(url)
    } catch (e) {
      setFehler(e.message)
    }
  }

  return (
    <div className="row g-4">
      <div className="col-lg-8">
        <Link to="/flugtreffen" className="btn btn-link px-0 mb-2">
          <i className="bi bi-arrow-left"></i> Zurück zur Übersicht
        </Link>
        <div className="card shadow-sm">
          <div className="card-body">
            <div className="d-flex justify-content-between align-items-start mb-3">
              <h1 className="h3 mb-0">{treffen.titel}</h1>
              <span className={`badge text-bg-${levelFarbe[treffen.erfahrungslevel] || 'secondary'}`}>
                {treffen.erfahrungslevel}
              </span>
            </div>

            {meldung && <div className="alert alert-success py-2">{meldung}</div>}
            {fehler && <div className="alert alert-danger py-2">{fehler}</div>}

            <dl className="row mb-0">
              <dt className="col-sm-3"><i className="bi bi-geo-alt-fill"></i> Flugspot</dt>
              <dd className="col-sm-9">{treffen.flugspot}</dd>

              <dt className="col-sm-3"><i className="bi bi-map"></i> Region</dt>
              <dd className="col-sm-9">{treffen.region}</dd>

              <dt className="col-sm-3"><i className="bi bi-calendar-event"></i> Termin</dt>
              <dd className="col-sm-9">
                {formatDatum(treffen.datum)} um {formatUhrzeit(treffen.uhrzeit)} Uhr
              </dd>

              <dt className="col-sm-3"><i className="bi bi-info-circle"></i> Status</dt>
              <dd className="col-sm-9">
                <span className={`badge ${voll ? 'text-bg-secondary' : 'text-bg-primary'}`}>
                  {voll ? 'Voll' : 'Offen'}
                </span>
              </dd>

              <dt className="col-sm-3"><i className="bi bi-card-text"></i> Beschreibung</dt>
              <dd className="col-sm-9">{treffen.beschreibung || '—'}</dd>
            </dl>
          </div>
        </div>

        <div className="card shadow-sm mt-4">
          <div className="card-header bg-white fw-semibold">
            <i className="bi bi-map"></i> Lage
            {!pos.exakt && <span className="text-muted fw-normal"> (ungefähre Regions-Position)</span>}
          </div>
          <MapContainer
            center={[pos.lat, pos.lng]}
            zoom={pos.exakt ? 11 : 8}
            scrollWheelZoom={false}
            style={{ height: '300px', width: '100%' }}
          >
            <TileLayer
              attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>-Mitwirkende'
              url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
            />
            <CircleMarker
              center={[pos.lat, pos.lng]}
              radius={10}
              pathOptions={{ color: '#0d6efd', fillColor: '#0d6efd', fillOpacity: 0.6 }}
            >
              <Popup>
                <strong>{treffen.flugspot}</strong> · {treffen.region}
              </Popup>
            </CircleMarker>
          </MapContainer>
        </div>
      </div>

      <div className="col-lg-4">
        <div className="card shadow-sm mb-3">
          <div className="card-body text-center">
            <h2 className="h5">
              <i className="bi bi-people-fill text-primary"></i>{' '}
              {treffen.teilnehmer_anzahl} / {treffen.max_teilnehmer}
            </h2>
            <p className="text-muted mb-3">
              {freiePlaetze > 0 ? `${freiePlaetze} freie Plätze` : 'Keine freien Plätze'}
            </p>
            <button
              className={`btn w-100 ${nimmtTeil ? 'btn-outline-danger' : 'btn-primary'}`}
              onClick={handleTeilnahme}
              disabled={busy || (voll && !nimmtTeil)}
            >
              {busy ? (
                '…'
              ) : nimmtTeil ? (
                <><i className="bi bi-x-circle"></i> Absagen</>
              ) : (
                <><i className="bi bi-check-circle"></i> Teilnehmen</>
              )}
            </button>
            {voll && !nimmtTeil && (
              <p className="small text-muted mt-2 mb-0">Dieses Treffen ist leider voll.</p>
            )}
          </div>
        </div>

        <div className="card shadow-sm mb-3">
          <div className="card-header bg-white fw-semibold">
            <i className="bi bi-cloud-sun"></i> Flugwetter
          </div>
          <div className="card-body">
            <Flugwetter treffen={treffen} detail />
            <p className="small text-muted mb-0 mt-2">
              Vorhersage für {formatDatum(treffen.datum)} um {formatUhrzeit(treffen.uhrzeit)} Uhr · Open-Meteo
            </p>
          </div>
        </div>

        <div className="card shadow-sm">
          <div className="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
            Teilnehmerliste ({teilnehmerListe.length})
            <button
              className="btn btn-sm btn-outline-primary"
              onClick={teilnehmerPdf}
              disabled={teilnehmerListe.length === 0}
              title="Teilnehmerliste als PDF herunterladen"
            >
              <i className="bi bi-file-earmark-pdf"></i> PDF
            </button>
          </div>
          <ul className="list-group list-group-flush">
            {teilnehmerListe.length === 0 && (
              <li className="list-group-item text-muted">Noch keine Teilnehmenden.</li>
            )}
            {teilnehmerListe.map((name) => (
              <li key={name} className="list-group-item d-flex align-items-center">
                <i className="bi bi-person-circle me-2 text-secondary"></i>
                {name}
                {name === pilotName && (
                  <span className="badge text-bg-light ms-auto">Du</span>
                )}
              </li>
            ))}
          </ul>
        </div>
      </div>

      <div className="col-12">
        <div className="card shadow-sm">
          <div className="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
            <span><i className="bi bi-cloud-sun text-primary"></i> Flugwetter im Detail</span>
            <button
              className="btn btn-sm btn-outline-primary"
              onClick={() => setWetterDetails((v) => !v)}
              aria-expanded={wetterDetails}
            >
              <i className={`bi ${wetterDetails ? 'bi-chevron-up' : 'bi-graph-up'}`}></i>{' '}
              {wetterDetails ? 'Einklappen' : 'Tagesverlauf & Details'}
            </button>
          </div>
          {wetterDetails && (
            <div className="card-body">
              <FlugwetterDetails treffen={treffen} />
            </div>
          )}
        </div>
      </div>
    </div>
  )
}
