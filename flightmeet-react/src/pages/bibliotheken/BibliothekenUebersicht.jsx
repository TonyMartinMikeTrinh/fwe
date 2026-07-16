import { Link } from 'react-router-dom'

// Übersichtsseite: stellt die 5 vorgestellten JavaScript-Bibliotheken als
// Karten-Grid dar und verlinkt auf die jeweilige Demo-Unterseite.

const BIBLIOTHEKEN = [
  {
    pfad: '/bibliotheken/karte',
    name: 'Leaflet',
    icon: 'bi-geo-alt',
    zweck: 'Interaktive Karten – Fluggebiete, Reiseziele und Anfahrt.',
    react: 'react-leaflet',
  },
  {
    pfad: '/bibliotheken/diagramme',
    name: 'Chart.js',
    icon: 'bi-bar-chart',
    zweck: 'Diagramme für Marktpreise, Schirmvergleiche und Teilnehmerzahlen.',
    react: 'react-chartjs-2',
  },
  {
    pfad: '/bibliotheken/shop',
    name: 'Fuse.js',
    icon: 'bi-search',
    zweck: 'Fuzzy-Suche im Shop – findet Artikel auch bei Tippfehlern.',
    react: 'direkt nutzbar',
  },
  {
    pfad: '/bibliotheken/formular',
    name: 'React Hook Form',
    icon: 'bi-ui-checks',
    zweck: 'Formular-Handling mit eingebauter Validierung über register-Regeln.',
    react: 'react-hook-form',
  },
  {
    pfad: '/bibliotheken/pdf',
    name: 'pdf-lib',
    icon: 'bi-file-earmark-pdf',
    zweck: 'PDFs erstellen und bearbeiten – Rechnungen und ausfüllbare Formulare.',
    react: 'direkt nutzbar',
  },
]

export default function BibliothekenUebersicht() {
  return (
    <div>
      <div className="fm-hero rounded-4 p-5 mb-5 text-center">
        <h1 className="display-5 fw-bold mb-3">
          <i className="bi bi-stack"></i> JavaScript-Bibliotheken
        </h1>
        <p className="lead mb-0 mx-auto" style={{ maxWidth: '680px' }}>
          Fünf funktionale Bibliotheken im Einsatz bei FlightMeet – jede mit einer
          eigenen Demo-Seite und einem passenden Anwendungsfall aus der Gleitschirm-Welt.
        </p>
      </div>

      <div className="row g-4">
        {BIBLIOTHEKEN.map((b) => (
          <div className="col-md-6 col-lg-4" key={b.pfad}>
            <Link to={b.pfad} className="text-decoration-none text-reset">
              <div className="card h-100 shadow-sm">
                <div className="card-body">
                  <i className={`bi ${b.icon} display-6 text-primary`}></i>
                  <h2 className="h5 mt-3">{b.name}</h2>
                  <p className="text-muted">{b.zweck}</p>
                </div>
                <div className="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                  <span className="badge text-bg-light">{b.react}</span>
                  <span className="text-primary">
                    Demo <i className="bi bi-arrow-right"></i>
                  </span>
                </div>
              </div>
            </Link>
          </div>
        ))}
      </div>
    </div>
  )
}
