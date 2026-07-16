import { NavLink } from 'react-router-dom'
import { useUser } from '../context/UserContext.jsx'

export default function Navbar({ items }) {
  const { pilotName, setPilotName, auth, istAdmin, logout } = useUser()

  const linkClass = ({ isActive }) =>
    'nav-link' + (isActive ? ' active fw-semibold' : '')

  return (
    <nav className="navbar navbar-expand-lg navbar-dark bg-primary">
      <div className="container">
        <NavLink className="navbar-brand fw-bold" to="/">
          <i className="bi bi-paragliding"></i> FlightMeet
        </NavLink>

        <button
          className="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#hauptnav"
          aria-controls="hauptnav"
          aria-expanded="false"
          aria-label="Navigation umschalten"
        >
          <span className="navbar-toggler-icon"></span>
        </button>

        <div className="collapse navbar-collapse" id="hauptnav">
          <ul className="navbar-nav me-auto">
            {items ? (
              // Dynamic-Modus: Navigation kommt aus der generierten Konfiguration.
              // Zusätzlich bleiben die echten, interaktiven Seiten erreichbar –
              // die generierten Sandbox-Seiten können nicht dorthin verlinken.
              <>
                {items.map((eintrag) => (
                  <li className="nav-item" key={eintrag.id ?? eintrag.path}>
                    <NavLink end={eintrag.path === '/'} className={linkClass} to={eintrag.path}>
                      {eintrag.label}
                    </NavLink>
                  </li>
                ))}
                {[
                  { path: '/flugtreffen', label: 'Flugtreffen' },
                  { path: '/gruppen', label: 'Gruppen' },
                ]
                  .filter((l) => !items.some((i) => i.path === l.path))
                  .map((l) => (
                    <li className="nav-item" key={l.path}>
                      <NavLink className={linkClass} to={l.path}>{l.label}</NavLink>
                    </li>
                  ))}
              </>
            ) : (
              <>
            <li className="nav-item"><NavLink end className={linkClass} to="/">Home</NavLink></li>
            <li className="nav-item"><NavLink className={linkClass} to="/flugtreffen">Flugtreffen</NavLink></li>
            <li className="nav-item"><NavLink className={linkClass} to="/gruppen">Gruppen</NavLink></li>
            <li className="nav-item"><NavLink className={linkClass} to="/chat">Chat</NavLink></li>
            {istAdmin && (
              <li className="nav-item"><NavLink className={linkClass} to="/admin">Admin</NavLink></li>
            )}
            <li className="nav-item"><NavLink className={linkClass} to="/anpassen">Anpassen</NavLink></li>

            <li className="nav-item dropdown">
              <a
                className="nav-link dropdown-toggle"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Bibliotheken
              </a>
              <ul className="dropdown-menu">
                <li><NavLink className="dropdown-item" to="/bibliotheken/karte">Karte · Leaflet</NavLink></li>
                <li><NavLink className="dropdown-item" to="/bibliotheken/diagramme">Diagramme · Chart.js</NavLink></li>
                <li><NavLink className="dropdown-item" to="/bibliotheken/shop">Shop-Suche · Fuse.js</NavLink></li>
                <li><NavLink className="dropdown-item" to="/bibliotheken/formular">Formular · React Hook Form + Zod</NavLink></li>
                <li><NavLink className="dropdown-item" to="/bibliotheken/pdf">PDF · pdf-lib</NavLink></li>
                <li><hr className="dropdown-divider" /></li>
                <li><NavLink className="dropdown-item" to="/bibliotheken">Übersicht</NavLink></li>
              </ul>
            </li>
              </>
            )}
          </ul>

          <div className="d-flex align-items-center gap-2">
            {auth ? (
              <>
                <span className="navbar-text text-white">
                  <i className="bi bi-person-circle me-1"></i>
                  {auth.name}
                  {istAdmin && <span className="badge bg-warning text-dark ms-2">Admin</span>}
                </span>
                <button className="btn btn-outline-light btn-sm" onClick={logout}>
                  <i className="bi bi-box-arrow-right"></i> Logout
                </button>
              </>
            ) : (
              <>
                <i className="bi bi-person-circle text-white"></i>
                <input
                  className="form-control form-control-sm"
                  style={{ maxWidth: '150px' }}
                  value={pilotName}
                  onChange={(e) => setPilotName(e.target.value)}
                  title="Dein Pilotenname (für Teilnahme an Flugtreffen)"
                  aria-label="Pilotenname"
                />
                <NavLink className="btn btn-outline-light btn-sm" to="/login">
                  <i className="bi bi-box-arrow-in-right"></i> Login
                </NavLink>
              </>
            )}
          </div>
        </div>
      </div>
    </nav>
  )
}
