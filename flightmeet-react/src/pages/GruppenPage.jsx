import { useEffect, useMemo, useState } from 'react'
import { Link } from 'react-router-dom'
import { Bar } from 'react-chartjs-2'
import 'chart.js/auto' // registriert alle Chart-Typen automatisch
import { getFlugtreffen } from '../api.js'

// "Gruppen" ist in der Aufgabe nicht näher spezifiziert -> hier als
// regionale Communities umgesetzt (abgeleitet aus den Flugtreffen).
export default function GruppenPage() {
  const [treffen, setTreffen] = useState([])
  const [fehler, setFehler] = useState(null)

  useEffect(() => {
    getFlugtreffen().then(setTreffen).catch((e) => setFehler(e.message))
  }, [])

  const gruppen = useMemo(() => {
    const map = new Map()
    for (const t of treffen) {
      if (!map.has(t.region)) map.set(t.region, { treffen: 0, piloten: 0 })
      const g = map.get(t.region)
      g.treffen += 1
      g.piloten += t.teilnehmer_anzahl
    }
    return [...map.entries()].sort((a, b) => a[0].localeCompare(b[0]))
  }, [treffen])

  return (
    <div>
      <h1 className="h3 mb-2">
        <i className="bi bi-people text-primary"></i> Gruppen
      </h1>
      <p className="text-muted">Regionale Flieger-Communities – gruppiert nach Region.</p>

      {fehler && <div className="alert alert-danger">{fehler}</div>}
      {gruppen.length === 0 && !fehler && (
        <div className="alert alert-info">Noch keine Gruppen vorhanden.</div>
      )}

      {gruppen.length > 0 && (
        <div className="card shadow-sm mb-4">
          <div className="card-body">
            <h2 className="h6 mb-3">
              <i className="bi bi-bar-chart text-primary"></i> Aktivität nach Region
            </h2>
            <Bar
              data={{
                labels: gruppen.map(([region]) => region),
                datasets: [
                  {
                    label: 'Flugtreffen',
                    data: gruppen.map(([, g]) => g.treffen),
                    backgroundColor: '#0d6efd',
                  },
                  {
                    label: 'Anmeldungen',
                    data: gruppen.map(([, g]) => g.piloten),
                    backgroundColor: '#0aa2c0',
                  },
                ],
              }}
              options={{ responsive: true, plugins: { legend: { position: 'bottom' } } }}
            />
          </div>
        </div>
      )}

      <div className="row g-4">
        {gruppen.map(([region, g]) => (
          <div className="col-md-6 col-lg-4" key={region}>
            <div className="card h-100 shadow-sm">
              <div className="card-body">
                <h5 className="card-title">
                  <i className="bi bi-geo-alt-fill text-primary"></i> {region}
                </h5>
                <p className="mb-1"><i className="bi bi-wind"></i> {g.treffen} Flugtreffen</p>
                <p className="mb-0"><i className="bi bi-people-fill"></i> {g.piloten} Anmeldungen</p>
              </div>
              <div className="card-footer bg-white border-0">
                <Link to="/flugtreffen" className="btn btn-outline-primary btn-sm w-100">
                  Treffen ansehen
                </Link>
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
