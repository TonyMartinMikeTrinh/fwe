import { useEffect, useState } from 'react'
import { Line, Chart } from 'react-chartjs-2'
import 'chart.js/auto' // registriert alle Chart-Typen automatisch
import { koordinaten } from '../data/fluggebiete.js'
import { flugwetter } from '../data/flugwetter.js'

// Ausführliche Flugwetter-Ansicht: Kennzahlen zur Flugzeit + Tagesverlauf als
// Diagramme (Open-Meteo). Teilt sich den gecachten Request mit dem Badge.

const DIRS = ['N', 'NO', 'O', 'SO', 'S', 'SW', 'W', 'NW']
const himmelsrichtung = (grad) => DIRS[Math.round(grad / 45) % 8]

const CHART_OPT = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { position: 'bottom' } },
}

function Kachel({ icon, label, wert, farbe = 'primary' }) {
  return (
    <div className="col-6 col-md-4 col-xl-2">
      <div className="border rounded p-2 h-100 text-center">
        <div className={`text-${farbe}`}><i className={`bi ${icon}`}></i> {label}</div>
        <div className="fs-5 fw-semibold">{wert}</div>
      </div>
    </div>
  )
}

export default function FlugwetterDetails({ treffen }) {
  const [w, setW] = useState(null)
  const [status, setStatus] = useState('laden') // laden | ok | keine

  useEffect(() => {
    let aktiv = true
    flugwetter(koordinaten(treffen.flugspot, treffen.region), treffen.datum, treffen.uhrzeit)
      .then((daten) => {
        if (!aktiv) return
        setW(daten)
        setStatus(daten ? 'ok' : 'keine')
      })
      .catch(() => { if (aktiv) setStatus('keine') })
    return () => { aktiv = false }
  }, [treffen.flugspot, treffen.region, treffen.datum, treffen.uhrzeit])

  if (status === 'laden') return <p className="text-muted mb-0">Lädt Tagesverlauf…</p>
  if (status === 'keine') {
    return (
      <p className="text-muted mb-0">
        <i className="bi bi-cloud-slash"></i> Für diesen Termin liegt keine Vorhersage vor (max. 16 Tage im Voraus).
      </p>
    )
  }

  const { stunden, index } = w
  const labels = stunden.zeit.map((z) => z.slice(11, 16)) // 'HH:MM'
  // Flugzeit-Stunde in den Diagrammen hervorheben.
  const markiere = stunden.zeit.map((_, k) => (k === index ? 5 : 0))

  const windData = {
    labels,
    datasets: [
      {
        label: 'Wind km/h',
        data: stunden.wind,
        borderColor: '#0d6efd',
        backgroundColor: 'rgba(13,110,253,.15)',
        tension: 0.3,
        fill: true,
        pointRadius: markiere,
      },
      {
        label: 'Böen km/h',
        data: stunden.boeen,
        borderColor: '#dc3545',
        backgroundColor: 'rgba(220,53,69,.1)',
        tension: 0.3,
        pointRadius: markiere,
      },
    ],
  }

  const tempRegenData = {
    labels,
    datasets: [
      {
        type: 'line',
        label: 'Temp °C',
        data: stunden.temp,
        borderColor: '#fd7e14',
        backgroundColor: 'rgba(253,126,20,.15)',
        tension: 0.3,
        fill: true,
        pointRadius: 0,
        yAxisID: 'y',
      },
      {
        type: 'bar',
        label: 'Regen mm',
        data: stunden.regen,
        backgroundColor: '#0dcaf0',
        yAxisID: 'y1',
      },
    ],
  }

  const tempRegenOpt = {
    ...CHART_OPT,
    scales: {
      y: { position: 'left', title: { display: true, text: '°C' } },
      y1: {
        position: 'right',
        beginAtZero: true,
        title: { display: true, text: 'mm' },
        grid: { drawOnChartArea: false },
      },
    },
  }

  return (
    <div>
      {/* Kennzahlen zur Flugzeit */}
      <div className="row g-2 mb-4">
        <Kachel icon="bi-thermometer-half" label="Temp" wert={`${w.temp} °C`} farbe="danger" />
        <Kachel icon="bi-wind" label="Wind" wert={`${w.wind} km/h`} />
        <Kachel icon="bi-tornado" label="Böen" wert={`${w.boeen} km/h`} farbe="danger" />
        <Kachel
          icon="bi-compass"
          label="Richtung"
          farbe="secondary"
          wert={
            <span>
              <i className="bi bi-arrow-up-short" style={{ display: 'inline-block', transform: `rotate(${w.richtung + 180}deg)` }}></i>
              {' '}aus {himmelsrichtung(w.richtung)}
            </span>
          }
        />
        <Kachel icon="bi-cloud-rain" label="Regen" wert={`${w.regen} mm`} farbe="info" />
        <div className="col-6 col-md-4 col-xl-2">
          <div className="border rounded p-2 h-100 text-center">
            <div className="text-secondary"><i className="bi bi-clouds"></i> Bewölkung</div>
            <div className="fs-5 fw-semibold">{w.wolken} %</div>
            <div className="progress mt-1" style={{ height: '5px' }}>
              <div className="progress-bar bg-secondary" style={{ width: `${w.wolken}%` }}></div>
            </div>
          </div>
        </div>
      </div>

      {/* Tagesverlauf */}
      <div className="row g-4">
        <div className="col-lg-6">
          <h3 className="h6"><i className="bi bi-wind text-primary"></i> Wind &amp; Böen im Tagesverlauf</h3>
          <div style={{ height: '260px' }}>
            <Line data={windData} options={CHART_OPT} />
          </div>
        </div>
        <div className="col-lg-6">
          <h3 className="h6"><i className="bi bi-thermometer-sun text-danger"></i> Temperatur &amp; Niederschlag</h3>
          <div style={{ height: '260px' }}>
            <Chart type="bar" data={tempRegenData} options={tempRegenOpt} />
          </div>
        </div>
      </div>
      <p className="small text-muted mb-0 mt-3">
        Der markierte Punkt zeigt die Flugzeit. Quelle: Open-Meteo · Zeitzone automatisch.
      </p>
    </div>
  )
}
