import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
// HashRouter statt BrowserRouter: läuft ohne Server-Rewrite in jedem
// Unterordner (ideal für SFTP-Upload auf den Uni-Server). URLs: .../#/flugtreffen
import { HashRouter } from 'react-router-dom'
import './index.css'
import App from './App.jsx'
import { UserProvider } from './context/UserContext.jsx'

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <HashRouter>
      <UserProvider>
        <App />
      </UserProvider>
    </HashRouter>
  </StrictMode>,
)
