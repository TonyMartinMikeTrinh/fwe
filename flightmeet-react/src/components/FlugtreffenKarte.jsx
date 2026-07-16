import { Link } from 'react-router-dom'
import { formatDatum, formatUhrzeit } from '../utils/format.js'
import Flugwetter from './Flugwetter.jsx'

const levelFarbe = {
  Anfänger: 'success',
  Fortgeschritten: 'warning',
  Profi: 'danger',
}

export default function FlugtreffenKarte({ treffen }) {
  const voll = treffen.voll || treffen.status === 'voll'

  return (
    <div className="col-md-6 col-lg-4">
      <div className="card h-100 shadow-sm">
        <div className="card-body">
          <div className="d-flex justify-content-between align-items-start mb-2">
            <h5 className="card-title mb-0">{treffen.titel}</h5>
            <span className={`badge text-bg-${levelFarbe[treffen.erfahrungslevel] || 'secondary'}`}>
              {treffen.erfahrungslevel}
            </span>
          </div>
          <p className="text-muted mb-2">
            <i className="bi bi-geo-alt-fill"></i> {treffen.flugspot} · {treffen.region}
          </p>
          <p className="mb-1">
            <i className="bi bi-calendar-event"></i> {formatDatum(treffen.datum)} um{' '}
            {formatUhrzeit(treffen.uhrzeit)} Uhr
          </p>
          <p className="mb-2">
            <i className="bi bi-people-fill"></i> {treffen.teilnehmer_anzahl} / {treffen.max_teilnehmer} Teilnehmende
          </p>
          <div className="d-flex flex-wrap gap-2">
            <span className={`badge ${voll ? 'text-bg-secondary' : 'text-bg-primary'}`}>
              {voll ? 'Voll' : 'Offen'}
            </span>
            <Flugwetter treffen={treffen} />
          </div>
        </div>
        <div className="card-footer bg-white border-0">
          <Link to={`/flugtreffen/${treffen.id}`} className="btn btn-outline-primary w-100">
            Details <i className="bi bi-arrow-right"></i>
          </Link>
        </div>
      </div>
    </div>
  )
}
