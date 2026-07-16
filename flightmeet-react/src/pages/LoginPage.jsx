import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { useUser } from '../context/UserContext.jsx'

/**
 * Token-Login. Admin (Admin/admin) → Admin-Bereich; jeder andere Name → Gast,
 * darf im Chat schreiben. Der Token landet im UserContext/localStorage.
 */
export default function LoginPage() {
  const { login } = useUser()
  const navigate = useNavigate()
  const [username, setUsername] = useState('')
  const [password, setPassword] = useState('')
  const [fehler, setFehler] = useState(null)
  const [laedt, setLaedt] = useState(false)

  const absenden = async (e) => {
    e.preventDefault()
    setLaedt(true)
    setFehler(null)
    try {
      const res = await login(username, password)
      navigate(res.role === 'admin' ? '/admin' : '/chat')
    } catch (err) {
      setFehler(err.message)
    } finally {
      setLaedt(false)
    }
  }

  return (
    <div className="row justify-content-center">
      <div className="col-md-5">
        <h1 className="h3 mb-3">
          <i className="bi bi-box-arrow-in-right text-primary"></i> Anmelden
        </h1>
        <p className="text-muted">
          Admin: <code>Admin</code> / <code>admin</code>. Sonst beliebiger Name = Gast
          (zum Schreiben im Chat).
        </p>
        {fehler && <div className="alert alert-danger">{fehler}</div>}
        <form onSubmit={absenden} className="card shadow-sm">
          <div className="card-body">
            <div className="mb-3">
              <label className="form-label">Name / Benutzer</label>
              <input
                className="form-control"
                value={username}
                onChange={(e) => setUsername(e.target.value)}
                autoFocus
                required
              />
            </div>
            <div className="mb-3">
              <label className="form-label">
                Passwort <span className="text-muted">(nur für Admin)</span>
              </label>
              <input
                type="password"
                className="form-control"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>
            <button className="btn btn-primary w-100" disabled={laedt}>
              {laedt ? 'Anmelden…' : 'Anmelden'}
            </button>
          </div>
        </form>
      </div>
    </div>
  )
}
