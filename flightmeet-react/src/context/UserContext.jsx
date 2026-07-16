import { createContext, useContext, useEffect, useState } from 'react'
import { login as apiLogin } from '../api.js'

// Zwei Dinge:
//  - auth: Token-Login {token, role, name} | null (für Admin-Bereich & Chat).
//  - pilotName: freier Name für Teilnahme an Flugtreffen (kein Login nötig).
// Beides im localStorage, damit ein Reload angemeldet bleibt.
const UserContext = createContext(null)

export function UserProvider({ children }) {
  const [auth, setAuth] = useState(() => {
    try {
      return JSON.parse(localStorage.getItem('fm_auth') || 'null')
    } catch {
      return null
    }
  })
  const [pilotName, setPilotName] = useState(
    () => localStorage.getItem('fm_pilot') || 'Gast-Pilot',
  )

  useEffect(() => {
    localStorage.setItem('fm_pilot', pilotName || '')
  }, [pilotName])

  async function login(username, password) {
    const res = await apiLogin(username, password) // { token, role, name }
    setAuth(res)
    localStorage.setItem('fm_auth', JSON.stringify(res))
    setPilotName(res.name)
    return res
  }

  function logout() {
    setAuth(null)
    localStorage.removeItem('fm_auth')
  }

  return (
    <UserContext.Provider
      value={{ auth, istAdmin: auth?.role === 'admin', login, logout, pilotName, setPilotName }}
    >
      {children}
    </UserContext.Provider>
  )
}

// Hook und Provider bewusst in einer Datei – bei einer Änderung lädt
// Fast Refresh dann eben die ganze Seite neu, das ist hier verschmerzbar.
// eslint-disable-next-line react-refresh/only-export-components
export function useUser() {
  return useContext(UserContext)
}
