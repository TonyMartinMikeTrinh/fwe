import { useEffect, useMemo, useState } from 'react'
import { Bar, Doughnut, Line } from 'react-chartjs-2'
import 'chart.js/auto' // registriert alle Chart-Typen automatisch
import { getFlugtreffen } from '../../api.js'
import { SCHIRM_PREISE, MARKT_ENTWICKLUNG } from '../../data/marktpreise.js'
import BibInfo from '../../components/BibInfo.jsx'

// Chart.js-Demo: kombiniert echte Flugtreffen-Daten (Teilnehmer, Auslastung,
// Erfahrungslevel) mit einem statischen Markt-/Schirmvergleich.

const BASIS_OPTIONEN = {
  responsive: true,
  plugins: { legend: { position: 'bottom' } },
}

function ChartKarte({ titel, children }) {
  return (
    <div className="col-lg-6">
      <div className="card shadow-sm h-100">
        <div className="card-body">
          <h2 className="h6 mb-3">{titel}</h2>
          {children}
        </div>
      </div>
    </div>
  )
}

export default function DiagrammePage() {
  const [treffen, setTreffen] = useState([])
  const [fehler, setFehler] = useState(null)

  useEffect(() => {
    getFlugtreffen()
      .then(setTreffen)
      .catch((e) => setFehler(e.message))
  }, [])

  // Balken: Teilnehmer pro Flugtreffen.
  const teilnehmerData = useMemo(
    () => ({
      labels: treffen.map((t) => t.titel),
      datasets: [
        {
          label: 'Teilnehmende',
          data: treffen.map((t) => Number(t.teilnehmer_anzahl) || 0),
          backgroundColor: '#0d6efd',
        },
      ],
    }),
    [treffen],
  )

  // Balken: Auslastung in Prozent.
  const auslastungData = useMemo(
    () => ({
      labels: treffen.map((t) => t.titel),
      datasets: [
        {
          label: 'Auslastung %',
          data: treffen.map((t) =>
            t.max_teilnehmer
              ? Math.round((Number(t.teilnehmer_anzahl) / Number(t.max_teilnehmer)) * 100)
              : 0,
          ),
          backgroundColor: '#0aa2c0',
        },
      ],
    }),
    [treffen],
  )

  // Doughnut: Verteilung nach Erfahrungslevel.
  const levelData = useMemo(() => {
    const zaehler = { Anfänger: 0, Fortgeschritten: 0, Profi: 0 }
    treffen.forEach((t) => {
      if (zaehler[t.erfahrungslevel] !== undefined) zaehler[t.erfahrungslevel]++
    })
    return {
      labels: Object.keys(zaehler),
      datasets: [
        {
          data: Object.values(zaehler),
          backgroundColor: ['#198754', '#ffc107', '#dc3545'],
        },
      ],
    }
  }, [treffen])

  // Statisch: Schirm-Preisvergleich.
  const preisData = {
    labels: SCHIRM_PREISE.map((s) => s.modell),
    datasets: [
      { label: 'Preis (€)', data: SCHIRM_PREISE.map((s) => s.preis), backgroundColor: '#6610f2' },
    ],
  }

  // Statisch: Marktpreis-Entwicklung.
  const marktData = {
    labels: MARKT_ENTWICKLUNG.map((m) => m.jahr),
    datasets: [
      {
        label: 'Ø EN-B-Schirm (€)',
        data: MARKT_ENTWICKLUNG.map((m) => m.preis),
        borderColor: '#fd7e14',
        backgroundColor: 'rgba(253,126,20,0.2)',
        tension: 0.3,
        fill: true,
      },
    ],
  }

  return (
    <div>
      <BibInfo
        name="Chart.js"
        icon="bi-bar-chart"
        zweck="Chart.js rendert Diagramme performant auf einem HTML5-Canvas. Über react-chartjs-2 nutzen wir es als React-Komponenten – hier für Teilnehmerzahlen, Auslastung und Marktpreise."
        npm="chart.js react-chartjs-2"
        doku="https://react-chartjs-2.js.org/"
      >
        <p className="mb-0 text-muted">
          Die ersten drei Diagramme nutzen <strong>echte API-Daten</strong>
          (<code>GET /api/flugtreffen</code>), die unteren beiden statische Markt-Beispieldaten.
        </p>
      </BibInfo>

      {fehler && <div className="alert alert-danger">{fehler}</div>}

      <div className="row g-4">
        <ChartKarte titel="Teilnehmende pro Flugtreffen (API)">
          <Bar data={teilnehmerData} options={BASIS_OPTIONEN} />
        </ChartKarte>
        <ChartKarte titel="Auslastung in % (API)">
          <Bar data={auslastungData} options={BASIS_OPTIONEN} />
        </ChartKarte>
        <ChartKarte titel="Treffen nach Erfahrungslevel (API)">
          <Doughnut data={levelData} options={BASIS_OPTIONEN} />
        </ChartKarte>
        <ChartKarte titel="Schirm-Preisvergleich (Beispieldaten)">
          <Bar data={preisData} options={BASIS_OPTIONEN} />
        </ChartKarte>
        <ChartKarte titel="Marktpreis-Entwicklung EN-B (Beispieldaten)">
          <Line data={marktData} options={BASIS_OPTIONEN} />
        </ChartKarte>
      </div>
    </div>
  )
}
