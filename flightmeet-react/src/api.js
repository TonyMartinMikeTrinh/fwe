// Zentrale Helfer für die FlightMeet-Microservices (CodeIgniter 4).
// Jede Domäne ist ein eigener Service; die Basis-URL je Domäne ist konfigurierbar:
//  - Dev:  Default '/api' → der Vite-Proxy (vite.config.js) verteilt nach Pfad auf
//          die Service-Ports (flugtreffen→8081, nachrichten→8082, personen→8083,
//          umsaetze→8084, gateway→8080). Gleiche Origin → kein CORS.
//  - Prod: pro Domäne über VITE_<DOMAIN>_BASE auf das jeweilige Service-Document-Root
//          zeigen (z. B. https://host/services/flugtreffen/public/api). CORS je Service.

const base = {
  flugtreffen: import.meta.env.VITE_FLUGTREFFEN_BASE || '/api',
  nachrichten: import.meta.env.VITE_NACHRICHTEN_BASE || '/api',
  personen:    import.meta.env.VITE_PERSONEN_BASE    || '/api',
  umsaetze:    import.meta.env.VITE_UMSAETZE_BASE    || '/api',
  gateway:     import.meta.env.VITE_GATEWAY_BASE     || '/api',
}

async function request(basis, pfad, options = {}) {
  const res = await fetch(basis + pfad, {
    ...options,
    headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
  })

  const rohtext = await res.text()
  let daten = null
  if (rohtext) {
    try {
      daten = JSON.parse(rohtext)
    } catch {
      daten = rohtext
    }
  }

  if (!res.ok) {
    let meldung = `Fehler ${res.status}`
    if (daten && daten.messages) {
      meldung =
        typeof daten.messages === 'string'
          ? daten.messages
          : Object.values(daten.messages).join(' ')
    } else if (typeof daten === 'string' && daten.trim()) {
      meldung = daten
    }
    throw new Error(meldung)
  }

  return daten
}

// ── Flugtreffen-Service ──────────────────────────────────────────────
export const getFlugtreffen = () => request(base.flugtreffen, '/flugtreffen')

export const getFlugtreffenDetail = (id) => request(base.flugtreffen, `/flugtreffen/${id}`)

export const createFlugtreffen = (daten) =>
  request(base.flugtreffen, '/flugtreffen', { method: 'POST', body: JSON.stringify(daten) })

export const teilnehmen = (id, pilotName) =>
  request(base.flugtreffen, `/flugtreffen/${id}/teilnehmen`, {
    method: 'POST',
    body: JSON.stringify({ pilot_name: pilotName }),
  })

export const absagen = (id, pilotName) =>
  request(base.flugtreffen, `/flugtreffen/${id}/teilnehmen`, {
    method: 'DELETE',
    body: JSON.stringify({ pilot_name: pilotName }),
  })

// ── Auth (Gateway) ───────────────────────────────────────────────────
export const login = (username, password) =>
  request(base.gateway, '/login', { method: 'POST', body: JSON.stringify({ username, password }) })

// ── Nachrichten-Service (Chat) ───────────────────────────────────────
export const getNachrichten = () => request(base.nachrichten, '/nachrichten')

// Schreiben nur mit Token (Bearer). Der Server nimmt den Autor aus dem Token.
export const sendeNachricht = (text, token) =>
  request(base.nachrichten, '/nachrichten', {
    method: 'POST',
    headers: token ? { Authorization: `Bearer ${token}` } : {},
    body: JSON.stringify({ text }),
  })

// ── Personen-Service (Admin-CRUD) ────────────────────────────────────
export const getPersonen = (suche = '', seite = 1) =>
  request(base.personen, `/personen?suche=${encodeURIComponent(suche)}&seite=${seite}`)

export const createPerson = (daten) =>
  request(base.personen, '/personen', { method: 'POST', body: JSON.stringify(daten) })

export const updatePerson = (id, daten) =>
  request(base.personen, `/personen/${id}`, { method: 'PUT', body: JSON.stringify(daten) })

export const deletePerson = (id) =>
  request(base.personen, `/personen/${id}`, { method: 'DELETE' })

// ── Umsaetze-Service (Report) ────────────────────────────────────────
export const getUmsaetze = () => request(base.umsaetze, '/umsaetze')

// ── Gateway: Dynamic-UI (Gemini + persistierte Konfiguration) ────────
export const getServices = () => request(base.gateway, '/services')

export const generateUi = (prompt) =>
  request(base.gateway, '/generate-ui', { method: 'POST', body: JSON.stringify({ prompt }) })

export const getUiConfig = () => request(base.gateway, '/ui-config')

export const saveUiConfig = (config) =>
  request(base.gateway, '/ui-config', { method: 'POST', body: JSON.stringify(config) })

export const resetUiConfig = () =>
  request(base.gateway, '/ui-config/reset', { method: 'POST' })

// Historie aller früher generierten Oberflächen + eine davon wieder aktivieren.
export const getUiVerlauf = () => request(base.gateway, '/ui-config/verlauf')

export const aktiviereUi = (id) =>
  request(base.gateway, `/ui-config/aktiviere/${id}`, { method: 'POST' })
