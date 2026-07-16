import { Link } from 'react-router-dom'

const features = [
  {
    icon: 'bi-search',
    titel: 'Flugtreffen finden & erstellen',
    text: 'Durchstöbere geplante Flugtage oder lege selbst ein neues Treffen an.',
  },
  {
    icon: 'bi-calendar-check',
    titel: 'Zu Flugtagen verabreden',
    text: 'Melde dich für Treffen an, sieh freie Plätze und wer noch dabei ist.',
  },
  {
    icon: 'bi-chat-dots',
    titel: 'Nachrichten austauschen',
    text: 'Bleib über den Gruppenchat mit der Community in Kontakt.',
  },
]

export default function HomePage() {
  return (
    <div>
      <div className="fm-hero rounded-4 p-5 mb-5 text-center">
        <h1 className="display-4 fw-bold mb-3">
          <i className="bi bi-paragliding"></i> FlightMeet
        </h1>
        <p className="lead mb-4 mx-auto" style={{ maxWidth: '640px' }}>
          Die Community-Plattform für Gleitschirmfliegerinnen und Gleitschirmflieger.
          Finde Flugtreffen, verabrede dich zu gemeinsamen Flugtagen und tausche dich aus.
        </p>
        <div className="d-flex gap-3 justify-content-center flex-wrap">
          <Link to="/flugtreffen" className="btn btn-light btn-lg">
            <i className="bi bi-wind"></i> Flugtreffen entdecken
          </Link>
          <Link to="/gruppen" className="btn btn-outline-light btn-lg">
            <i className="bi bi-people"></i> Gruppen ansehen
          </Link>
        </div>
      </div>

      <div className="row g-4">
        {features.map((f) => (
          <div className="col-md-4" key={f.titel}>
            <div className="card h-100 shadow-sm text-center">
              <div className="card-body">
                <i className={`bi ${f.icon} display-5 text-primary`}></i>
                <h2 className="h5 mt-3">{f.titel}</h2>
                <p className="text-muted mb-0">{f.text}</p>
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
