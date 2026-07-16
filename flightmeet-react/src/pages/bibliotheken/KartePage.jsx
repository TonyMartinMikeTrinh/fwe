import { useEffect, useMemo, useState } from 'react'
import { Link } from 'react-router-dom'
import { MapContainer, TileLayer, CircleMarker, Popup } from 'react-leaflet'
import 'leaflet/dist/leaflet.css'
import { getFlugtreffen } from '../../api.js'
import { koordinaten } from '../../data/fluggebiete.js'
import { formatDatum, formatUhrzeit } from '../../utils/format.js'
import BibInfo from '../../components/BibInfo.jsx'

// Leaflet-Demo: zeigt die echten Flugtreffen aus der API als Marker auf einer
// OpenStreetMap-Karte. Koordinaten kommen aus data/fluggebiete.js (Backend liefert
// keine). CircleMarker statt Standard-Marker -> kein Icon-Asset-Problem mit Vite.

const KARTEN_MITTE = [48.5, 11.0] // Alpenraum / Süddeutschland

export default function KartePage() {
  const [treffen, setTreffen] = useState([])
  const [fehler, setFehler] = useState(null)

  useEffect(() => {
    getFlugtreffen()
      .then(setTreffen)
      .catch((e) => setFehler(e.message))
  }, [])

  // Jedes Treffen um seine Kartenposition anreichern.
  const marker = useMemo(
    () =>
      treffen.map((t) => ({
        ...t,
        pos: koordinaten(t.flugspot, t.region),
      })),
    [treffen],
  )

  return (
    <div>
      <BibInfo
        name="Leaflet"
        icon="bi-geo-alt"
        zweck="Leaflet ist die führende Open-Source-Bibliothek für interaktive Karten. In React binden wir sie über react-leaflet ein – ideal, um Fluggebiete, Reiseziele und die Anfahrt darzustellen."
        npm="leaflet react-leaflet"
        doku="https://react-leaflet.js.org/"
      >
        <p className="mb-0 text-muted">
          Die Marker unten stammen aus den <strong>echten Flugtreffen</strong> der API
          (<code>GET /api/flugtreffen</code>). Ein <strong>voller</strong> Kreis = exakte
          Spot-Koordinate, ein <strong>offener</strong> Kreis = grobe Regions-Position.
        </p>
      </BibInfo>

      {fehler && <div className="alert alert-danger">{fehler}</div>}

      <div className="card shadow-sm">
        <MapContainer
          center={KARTEN_MITTE}
          zoom={6}
          scrollWheelZoom={false}
          style={{ height: '60vh', width: '100%', borderRadius: '0.375rem' }}
        >
          <TileLayer
            attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>-Mitwirkende'
            url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
          />
          {marker.map((t) => (
            <CircleMarker
              key={t.id}
              center={[t.pos.lat, t.pos.lng]}
              radius={10}
              pathOptions={{
                color: t.pos.exakt ? '#0d6efd' : '#6c757d',
                fillColor: t.pos.exakt ? '#0d6efd' : '#adb5bd',
                fillOpacity: 0.6,
              }}
            >
              <Popup>
                <strong>{t.titel}</strong>
                <br />
                <i className="bi bi-geo-alt-fill"></i> {t.flugspot} · {t.region}
                <br />
                <i className="bi bi-calendar-event"></i> {formatDatum(t.datum)} um{' '}
                {formatUhrzeit(t.uhrzeit)} Uhr
                <br />
                <i className="bi bi-people-fill"></i> {t.teilnehmer_anzahl} / {t.max_teilnehmer}{' '}
                Teilnehmende
                <br />
                <Link to={`/flugtreffen/${t.id}`}>Zur Detailseite →</Link>
              </Popup>
            </CircleMarker>
          ))}
        </MapContainer>
      </div>
    </div>
  )
}
