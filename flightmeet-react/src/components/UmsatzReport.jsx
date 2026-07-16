import { useEffect, useMemo, useState } from 'react'
import { Bar } from 'react-chartjs-2'
import 'chart.js/auto' // registriert alle Chart-Typen automatisch
import { getUmsaetze } from '../api.js'

const eur = (n) => n.toLocaleString('de-DE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 })

export default function UmsatzReport() {
  const [ums, setUms] = useState([])
  const [fehler, setFehler] = useState(null)

  useEffect(() => {
    getUmsaetze().then(setUms).catch((e) => setFehler(e.message))
  }, [])

  const chartData = useMemo(() => ({
    labels: ums.map((u) => `${String(u.monat).padStart(2, '0')}/${u.jahr}`),
    datasets: [
      {
        label: 'Umsatz (€)',
        data: ums.map((u) => u.umsatz),
        backgroundColor: '#0d6efd',
      },
    ],
  }), [ums])

  const gesamt = ums.reduce((s, u) => s + u.umsatz, 0)
  const schnitt = ums.length ? Math.round(gesamt / ums.length) : 0

  return (
    <section>
      <h2 className="h5 mb-3"><i className="bi bi-graph-up-arrow text-primary"></i> Umsätze</h2>

      {fehler && <div className="alert alert-danger py-2">{fehler}</div>}

      <div className="row g-3 mb-3">
        <div className="col-sm-4">
          <div className="border rounded p-2 text-center">
            <div className="text-muted small">Gesamtumsatz</div>
            <div className="fs-5 fw-semibold">{eur(gesamt)}</div>
          </div>
        </div>
        <div className="col-sm-4">
          <div className="border rounded p-2 text-center">
            <div className="text-muted small">Ø pro Monat</div>
            <div className="fs-5 fw-semibold">{eur(schnitt)}</div>
          </div>
        </div>
        <div className="col-sm-4">
          <div className="border rounded p-2 text-center">
            <div className="text-muted small">Monate erfasst</div>
            <div className="fs-5 fw-semibold">{ums.length}</div>
          </div>
        </div>
      </div>

      <div className="card shadow-sm">
        <div className="card-body" style={{ height: '320px' }}>
          <Bar
            data={chartData}
            options={{
              responsive: true,
              maintainAspectRatio: false,
              plugins: { legend: { position: 'bottom' } },
            }}
          />
        </div>
      </div>
    </section>
  )
}
