import { lazy, Suspense, useCallback, useEffect, useState } from 'react'
import { Routes, Route, Navigate } from 'react-router-dom'
import Navbar from './components/Navbar.jsx'
import HomePage from './pages/HomePage.jsx'
import FlugtreffenListe from './pages/FlugtreffenListe.jsx'
import ChatPage from './pages/ChatPage.jsx'
import LoginPage from './pages/LoginPage.jsx'
import { useUser } from './context/UserContext.jsx'
import { getUiConfig, resetUiConfig } from './api.js'

// Seiten mit schweren Libs (Leaflet, Chart.js, React Hook Form) lazy laden –
// so landen sie in eigenen Chunks und nur beim Aufruf der jeweiligen Seite.
const FlugtreffenDetail = lazy(() => import('./pages/FlugtreffenDetail.jsx'))
const FlugtreffenFormular = lazy(() => import('./pages/FlugtreffenFormular.jsx'))
const GruppenPage = lazy(() => import('./pages/GruppenPage.jsx'))
const BibliothekenUebersicht = lazy(() => import('./pages/bibliotheken/BibliothekenUebersicht.jsx'))
const KartePage = lazy(() => import('./pages/bibliotheken/KartePage.jsx'))
const DiagrammePage = lazy(() => import('./pages/bibliotheken/DiagrammePage.jsx'))
const ShopSuchePage = lazy(() => import('./pages/bibliotheken/ShopSuchePage.jsx'))
const FormularPage = lazy(() => import('./pages/bibliotheken/FormularPage.jsx'))
const PdfPage = lazy(() => import('./pages/bibliotheken/PdfPage.jsx'))
const AdminPage = lazy(() => import('./pages/AdminPage.jsx'))
const AnpassenPage = lazy(() => import('./pages/AnpassenPage.jsx'))
const DynamicPage = lazy(() => import('./components/DynamicPage.jsx'))

const Laedt = () => <p className="text-muted">Lädt…</p>

const Footer = () => (
  <footer className="bg-dark text-white-50 text-center py-3">
    <small>
      &copy; {new Date().getFullYear()} FlightMeet &middot; Team 18 &middot; FWE Übungsblatt 3
    </small>
  </footer>
)

export default function App() {
  // config === null  → Standard-Modus (feste Routen).
  // config gesetzt   → Dynamic-Modus (Routen aus der generierten Konfiguration).
  const [zustand, setZustand] = useState({ laedt: true, config: null })

  // setState bewusst nur in .then/.catch-Callbacks (nicht synchron im Effekt),
  // damit die Lint-Regel react-hooks/set-state-in-effect nicht anschlägt.
  const ladeConfig = useCallback(
    () =>
      getUiConfig()
        .then((config) => {
          const aktiv = config && Array.isArray(config.pages) && config.pages.length > 0
          setZustand({ laedt: false, config: aktiv ? config : null })
        })
        // Netz-/Serverfehler → Fallback auf Standard-UI.
        .catch(() => setZustand({ laedt: false, config: null })),
    [],
  )

  useEffect(() => {
    ladeConfig()
  }, [ladeConfig])

  if (zustand.laedt) {
    return <div className="container py-5 text-center text-muted">Lädt…</div>
  }

  return zustand.config ? (
    <DynamischeApp config={zustand.config} onReset={ladeConfig} />
  ) : (
    <StandardApp onConfigChange={ladeConfig} />
  )
}

// ── Standard-Modus: feste, vordefinierte Seitenstruktur ────────────────
function StandardApp({ onConfigChange }) {
  const { istAdmin } = useUser()

  return (
    <div className="d-flex flex-column min-vh-100">
      <Navbar />
      <main className="container py-4 flex-grow-1">
        <Suspense fallback={<Laedt />}>
          <Routes>
            <Route path="/" element={<HomePage />} />
            <Route path="/login" element={<LoginPage />} />
            <Route path="/flugtreffen" element={<FlugtreffenListe />} />
            <Route path="/flugtreffen/neu" element={<FlugtreffenFormular />} />
            <Route path="/flugtreffen/:id" element={<FlugtreffenDetail />} />
            <Route path="/gruppen" element={<GruppenPage />} />
            <Route path="/chat" element={<ChatPage />} />
            <Route path="/anpassen" element={<AnpassenPage onConfigChange={onConfigChange} />} />
            <Route path="/bibliotheken" element={<BibliothekenUebersicht />} />
            <Route path="/bibliotheken/karte" element={<KartePage />} />
            <Route path="/bibliotheken/diagramme" element={<DiagrammePage />} />
            <Route path="/bibliotheken/shop" element={<ShopSuchePage />} />
            <Route path="/bibliotheken/formular" element={<FormularPage />} />
            <Route path="/bibliotheken/pdf" element={<PdfPage />} />
            {/* Admin-Bereich nur mit Admin-Login, sonst zurück zum Login. */}
            <Route path="/admin" element={istAdmin ? <AdminPage /> : <Navigate to="/login" replace />} />
            <Route path="*" element={<HomePage />} />
          </Routes>
        </Suspense>
      </main>
      <Footer />
    </div>
  )
}

// Diese Pfade sind „reserviert" für die echten React-Seiten – Karte, RSVP,
// Suche/Filter, Diagramm und Formular sind in einer Sandbox nicht nachbaubar.
// Eine generierte Seite mit gleichem Pfad wird verworfen (die echte gewinnt),
// d. h. /flugtreffen und /gruppen sind für die KI gesperrt.
const RESERVIERTE_ROUTEN = [
  { path: '/flugtreffen', element: <FlugtreffenListe /> },
  { path: '/flugtreffen/neu', element: <FlugtreffenFormular /> },
  { path: '/flugtreffen/:id', element: <FlugtreffenDetail /> },
  { path: '/gruppen', element: <GruppenPage /> },
]
const RESERVIERTE_PFADE = new Set(RESERVIERTE_ROUTEN.map((r) => r.path))

// ── Dynamic-Modus: Navigation + Routen aus der generierten Konfiguration ─
function DynamischeApp({ config, onReset }) {
  const startseite = config.pages.find((p) => p.path === '/') ?? config.pages[0]

  const zuruecksetzen = async () => {
    await resetUiConfig()
    onReset()
  }

  return (
    <div className="d-flex flex-column min-vh-100">
      <Navbar items={config.navigation} />
      <div className="alert alert-info d-flex flex-wrap gap-2 justify-content-between align-items-center rounded-0 mb-0 py-2">
        <span>
          <i className="bi bi-robot"></i> KI-Modus aktiv – diese Oberfläche wurde generiert.
        </span>
        <button className="btn btn-sm btn-outline-dark" onClick={zuruecksetzen}>
          Standard-UI wiederherstellen
        </button>
      </div>
      <main className="container py-4 flex-grow-1">
        <Suspense fallback={<Laedt />}>
          <Routes>
            {RESERVIERTE_ROUTEN.map((r) => (
              <Route key={r.path} path={r.path} element={r.element} />
            ))}
            {config.pages
              .filter((page) => !RESERVIERTE_PFADE.has(page.path))
              .map((page) => (
                <Route key={page.id} path={page.path} element={<DynamicPage page={page} />} />
              ))}
            <Route path="*" element={<DynamicPage page={startseite} />} />
          </Routes>
        </Suspense>
      </main>
      <Footer />
    </div>
  )
}
