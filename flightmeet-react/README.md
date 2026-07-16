# FlightMeet – React-Frontend (FWE Übungsblatt 3, Gruppe A)

React-SPA (Vite) für die Gleitschirm-Community-Plattform **FlightMeet**.
Backend ist die CodeIgniter-4-REST-API im Hauptprojekt (`../app/Controllers/Api`).

## Voraussetzungen
- Node.js (LTS) + npm
- Laufende CodeIgniter-API + MySQL mit eingespieltem `../sql/flightmeet.sql`

## Entwicklung (lokal)
```bash
# 1. CodeIgniter-API starten (im Projekt-Root, eine Ebene höher)
cd ..
php spark serve            # läuft auf http://localhost:8080

# 2. React-Dev-Server starten (in diesem Ordner)
cd flightmeet-react
npm install
npm run dev                # läuft auf http://localhost:5173
```
Der Vite-Proxy (`vite.config.js`) leitet `/api` automatisch an `http://localhost:8080`
weiter – Frontend und API sind dadurch gleiche Origin (kein CORS-Problem).

## Deployment auf den Uni-Server (per SFTP)
React-Quelltext läuft **nicht** direkt auf dem Server – er muss erst **gebaut** werden.

```bash
npm run build              # erzeugt den Ordner dist/
```
Danach **nur den Inhalt von `dist/`** per SFTP hochladen, z. B. nach
`.../public/flightmeet/` auf dem Server. Aufruf dann unter
`https://team18.wi1cm.uni-trier.de/public/flightmeet/`.

- Die API-URL für den Build steht in `.env.production` (`VITE_API_BASE=/public/api`).
- Dank `base: './'` (relative Pfade) + HashRouter läuft die App in jedem
  Unterordner ohne zusätzliche Server-Konfiguration (kein `.htaccess`-Rewrite nötig).

Das CodeIgniter-Backend (Ordner `app/`, `public/` usw.) wird wie gewohnt
per SFTP hochgeladen; die Tabellen werden einmalig mit `sql/flightmeet.sql`
in der MySQL-Datenbank angelegt.

## Projektstruktur
```
src/
├── api.js                 Fetch-Helfer für die REST-API
├── context/UserContext    aktueller Pilotenname (localStorage, kein Login nötig)
├── components/            Navbar, FlugtreffenKarte
├── pages/                 Home, Liste, Detail, Formular, Gruppen, Chat
└── utils/format.js        Datum/Uhrzeit-Formatierung
```
