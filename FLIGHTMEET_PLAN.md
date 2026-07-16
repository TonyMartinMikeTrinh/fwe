# FlightMeet — Übungsblatt 3 (Gruppe A: React + CodeIgniter 4)

## Context

Übungsblatt 3 ("Fortgeschrittene Webentwicklung", Sommer 2026) verlangt einen Prototyp für
eine Community-Plattform für Gleitschirmflieger namens **FlightMeet**. Gruppe A setzt dies als
**React-SPA mit clientseitigem State + CodeIgniter-4-REST-API + MySQL** um.

Gearbeitet wird auf Branch **`a3`** (von `a1` abgezweigt, enthält die bestehende Rallye-App).
FlightMeet wird **additiv** ergänzt:
- Die CI-Installation bekommt eine neue, getrennte **`/api`-REST-Schicht** für FlightMeet.
  Die Rallye-Controller/Models/Views bleiben unangetastet daneben liegen.
- Das React-Frontend liegt in einem **eigenen Unterordner** `flightmeet-react/` (Vite).

Ziel: Alle Aufgaben 1–9.

---

## Architektur-Überblick

```
fwe/ (Branch a3)
├── app/                              ← bestehende CodeIgniter-App (Rallye bleibt liegen)
│   ├── Controllers/Api/Flugtreffen.php   [neu]  JSON-Endpoints
│   ├── Controllers/Api/Nachrichten.php   [neu]  Chat-Endpoints
│   ├── Models/FlugtreffenModel.php       [neu]
│   ├── Models/TeilnahmeModel.php         [neu]
│   ├── Models/NachrichtModel.php         [neu]
│   ├── Filters/Cors.php                  [neu]  CORS für /api
│   └── Config/{Routes,Filters}.php       [edit] api-Routen + CSRF-Ausnahme + CORS-Alias
├── sql/flightmeet.sql                [neu]  CREATE TABLE + Demo-Daten
└── flightmeet-react/                 [neu]  Vite-React-SPA
    ├── vite.config.js                       Proxy /api → http://localhost:8080
    └── src/{App,api,pages/*,components/*,context/*}
```

**Dev-Setup:** CI läuft über `php spark serve` (Port 8080), React über `npm run dev` (Port 5173).
Vite-Proxy leitet `/api`-Requests an `:8080` weiter → kein CORS-Problem in der Entwicklung.

---

## Teil A — Backend (CodeIgniter REST-API)

### 1. Datenbank — `sql/flightmeet.sql`
- **`flugtreffen`**: id, titel, flugspot, region, datum, uhrzeit, erfahrungslevel
  (Anfänger|Fortgeschritten|Profi), beschreibung, max_teilnehmer, status
  (offen|voll|abgesagt), erstellt_am. + Demo-Daten.
- **`teilnahmen`**: id, flugtreffen_id (FK), pilot_name, erstellt_am.
- **`nachrichten`** (Chat): id, autor, text, erstellt_am.

### 2. Models (`CodeIgniter\Model`, `$returnType='array'`)
- `FlugtreffenModel` — `mitTeilnehmerzahl()` (LEFT JOIN + COUNT), `findMitTeilnehmern($id)`.
- `TeilnahmeModel` — `byFlugtreffen($id)`, `existiert($id,$name)`, `anzahl($id)`.
- `NachrichtModel` — `alle()`.

### 3. Controller (JSON via `ResponseTrait`)
| Methode | Route | Aufgabe |
|---|---|---|
| GET | `/api/flugtreffen` | 4 |
| GET | `/api/flugtreffen/(:num)` | 5 |
| POST | `/api/flugtreffen` | 7 |
| POST | `/api/flugtreffen/(:num)/teilnehmen` | 6 |
| DELETE | `/api/flugtreffen/(:num)/teilnehmen` | 6 |
| GET | `/api/nachrichten` | 9 |
| POST | `/api/nachrichten` | 9 |

Suche/Filter (4b) clientseitig in React.

### 4. Routing & CORS/CSRF
- `$routes->group('api', ['filter'=>'cors'], ...)` + OPTIONS-Preflight.
- `app/Filters/Cors.php` + Alias in `Config/Filters.php`.
- CSRF für `api/*` ausnehmen.

---

## Teil B — Frontend (React + Vite)

- **Aufgabe 1:** `npm create vite@latest flightmeet-react -- --template react`, `react-router-dom`,
  Bootstrap 5.3 per CDN, Vite-Proxy `/api → :8080`.
- `src/api.js` — Fetch-Helfer für alle Endpoints.
- `src/context/UserContext.jsx` — aktueller Pilot (localStorage, kein Login nötig).
- Routing (`App.jsx` + `Navbar.jsx`): `/`, `/flugtreffen`, `/flugtreffen/:id`,
  `/flugtreffen/neu`, `/gruppen`, `/chat`.

| Datei | Aufgabe |
|---|---|
| `pages/HomePage.jsx` | 2 |
| `components/Navbar.jsx` | 3 |
| `pages/FlugtreffenListe.jsx` | 4, 4b |
| `components/FlugtreffenKarte.jsx` | 4 |
| `pages/FlugtreffenDetail.jsx` | 5, 6 |
| `pages/FlugtreffenFormular.jsx` | 7 |
| `pages/GruppenPage.jsx` | 3 |
| `pages/ChatPage.jsx` | 9 |

**State-Prinzip:** Daten via `fetch` aus der API in React-State; Aktionen aktualisieren
State optimistisch + synchronisieren mit API.

---

## Verifikation
1. `sql/flightmeet.sql` in `db_team18` einspielen.
2. `php spark serve` → `curl http://localhost:8080/api/flugtreffen`.
3. `cd flightmeet-react && npm install && npm run dev`.
4. Durchklicken: Navigation ohne Reload, Liste+Suche+Filter, Detail+Teilnehmen/Absagen,
   Treffen anlegen (bleibt nach Reload), Chat.
5. `npm run build` läuft durch.

---

## Notizen
- Rallye-Code auf `a3` bleibt liegen (stört nicht).
- Kein Login (Aufgabe fordert keins): Pilotname aus localStorage.
- „Gruppen"-Seite ist nicht spezifiziert → minimal gehalten.

---

## Erweiterung — KI-generierte, DB-persistierte Dynamic-UI

> **Update:** Die vier Domänen sind inzwischen eigene Microservices (siehe Abschnitt
> „Microservices-Architektur" unten). Die Dynamic-UI-Schicht lebt jetzt im **Gateway**.

Additive Zusatzschicht über den Aufgaben 1–9 (Details: `~/.claude/plans/sparkling-dazzling-lake.md`).

**Backend (neue `/api`-Endpoints, JSON-only):**
- `GET  /api/services` — Katalog aller Services (Endpunkte + JSON-Form), Single Source of Truth.
- `POST /api/generate-ui` — `{prompt}` → Gemini generiert `{navigation, pages}` (HTML/CSS/JS pro Seite); Antwort serverseitig validiert.
- `GET/POST /api/ui-config`, `POST /api/ui-config/reset`, `DELETE /api/ui-config` — aktive UI-Konfiguration persistieren/laden/zurücksetzen (Tabelle `ui_config`, immer max. eine aktiv, Historie bleibt).
- Neue Dateien: `Controllers/Api/{GenerateUi,UiConfig}.php`, `Models/UiConfigModel.php`, `Libraries/UiConfigValidator.php`.

**Frontend:** `App.jsx` prüft beim Start `GET /api/ui-config`. Aktive Config → dynamische Navigation + Routen, jede Seite in `<iframe sandbox="allow-scripts">` (Daten nur per `postMessage`, `components/DynamicPage.jsx`). Keine/Fehler → Standard-UI (Fallback). Prompt-Eingabe + Reset unter `/anpassen`.

**Setup / Deploy:**
- `.env` (gitignored, nur auf Server): `gemini.apiKey = <key>`, optional `gemini.model = gemini-flash-latest`. Nie im Frontend/Build.
- DB: `sql/flightmeet.sql` (inkl. `ui_config`) per phpMyAdmin importieren **oder** einmalig `/setup-flightmeet?secret=…`.
- `npm run build` → `dist/` ins `public/` des CI-Service (gleiche Origin → kein CORS).

**Getestet:** `php sql/validate_selftest.php` (Validierung) grün · `GET /api/services` → 200 · Gemini-Key + Modell `gemini-flash-latest` + Response-Parsing live bestätigt · `npm run lint` + `npm run build` grün.
**Lokal nicht testbar:** `ui_config`-Endpoints (kein lokales MySQL) und der PHP-seitige Gemini-Call (Windows-PHP ohne CA-Bundle → SSL-Fehler; auf dem Linux-Server ok). Fehlerpfad liefert sauberes 502/503 → Frontend-Fallback.

---

## Microservices-Architektur

Die Domänen sind **eigenständige CodeIgniter-4-Services**, die sich EIN `vendor/`
(Framework) über `Paths::$systemDirectory` teilen. Jeder Service hat eigenes
`app/` (Controller, Models, Config, **Migrations**, Seeds), eigenes `public/`,
eigenes `spark`, eigene `.env`. Isolation = separater Prozess + eigenes APPPATH;
möglich, weil `App\`/`Config\` aus dem Root-`composer.json` entfernt sind und
CI4s Autoloader `App`/`Config` pro App aus dem jeweiligen APPPATH auflöst.

| Service | Port (Dev) | Tabellen | REST-API |
|---|---|---|---|
| **gateway** (= `app/`) | 8080 | ui_config | `/api/services`, `/api/generate-ui`, `/api/ui-config` + Rallye |
| flugtreffen | 8081 | flugtreffen, teilnahmen | `/api/flugtreffen*` |
| nachrichten | 8082 | nachrichten | `/api/nachrichten` |
| personen | 8083 | personen | `/api/personen*` |
| umsaetze | 8084 | umsaetze | `/api/umsaetze` |

Jeder Service hat zusätzlich `GET /health` (DB-frei) zur Prüfung.

### Lokal starten (Dev)
```
# Alle Services (PowerShell). Falls die Skriptausführung blockiert ist,
# die 5 Zeilen unten einzeln ausführen:
powershell -File services/serve-all.ps1

# manuell, je Service ein Terminal (aus dem Projekt-Root):
php -S 127.0.0.1:8080 -t public                     vendor/codeigniter4/framework/system/rewrite.php
php -S 127.0.0.1:8081 -t services/flugtreffen/public vendor/codeigniter4/framework/system/rewrite.php
php -S 127.0.0.1:8082 -t services/nachrichten/public vendor/codeigniter4/framework/system/rewrite.php
php -S 127.0.0.1:8083 -t services/personen/public    vendor/codeigniter4/framework/system/rewrite.php
php -S 127.0.0.1:8084 -t services/umsaetze/public     vendor/codeigniter4/framework/system/rewrite.php

# Frontend (verteilt /api/* per Vite-Proxy auf die Ports):
cd flightmeet-react && npm run dev
```

### DB-Setup (Migrations, je Service)
```
php services/flugtreffen/spark migrate && php services/flugtreffen/spark db:seed DemoSeeder
php services/nachrichten/spark migrate && php services/nachrichten/spark db:seed DemoSeeder
php services/personen/spark migrate      # Daten via sql/fwe.sql (setup-fwe)
php services/umsaetze/spark migrate       # Daten via sql/fwe.sql (setup-fwe)
php spark migrate                          # Gateway: ui_config
```
Alternativ weiterhin die `.sql`-Dumps per phpMyAdmin (`sql/flightmeet.sql`,
`sql/fwe.sql`). Alle Services teilen sich die eine Uni-DB `db_team18`
(Zugangsdaten in `app/Config/Database.php`, je Service kopiert).

### Deploy (Shared Hosting)
- Je Service ein eigenes Document-Root (`services/<name>/public/`), Gateway =
  `public/`. React-Build (`npm run build`) ins Gateway-`public/`.
- `flightmeet-react/.env.production`: `VITE_<DOMAIN>_BASE` je Service (Default
  `/api` funktioniert, wenn der Webserver `/api/<domain>` an den Service leitet).
- Gemini-Key nur in Gateway-`.env`. Service-URLs für den Katalog optional in
  Gateway-`.env` (`service.<domain>.url`, siehe `env`-Template).

**Getestet:** Autoload-Spike (Service lädt eigenes APPPATH, Gateway parallel ok) ·
alle 5 Services booten, `/health` → 200 · Domain-Routen erreichen ihre Controller
(500 nur mangels lokalem MySQL) · `spark routes`/`migrate`-Discovery je Service ·
Gateway-Katalog zeigt Service-URLs, `/api/flugtreffen` am Gateway → 404 ·
`npm run lint` + `npm run build` grün.
