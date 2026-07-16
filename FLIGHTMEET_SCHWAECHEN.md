# FlightMeet — Schwächen & Schleifen-Review

Ehrliches Kurzfazit vorweg: Der React-Teil ist **überwiegend sauber**. Listen
werden fast überall deklarativ mit `.map()` gerendert, teure Berechnungen
stecken in `useMemo`, das Backend hat **keine** N+1-Schleifen (Teilnehmerzahl
kommt per `JOIN`+`COUNT` in *einem* Query, siehe `FlugtreffenModel.php:54`).

Die Schwächen sind also punktuell, nicht strukturell. Hier stehen sie mit
`Datei:Zeile`, nach Wichtigkeit sortiert.

---

## 1. Allgemeine Schwächen

### 1.1 Der Chat aktualisiert sich nicht — `ChatPage.jsx:13`
Nachrichten werden **einmal** beim Laden geholt. Danach wird nur die *eigene*
gesendete Nachricht lokal angehängt (`ChatPage.jsx:28`). Nachrichten anderer
Piloten erscheinen nie, bis man die Seite neu lädt. Für einen "Gruppenchat" das
größte Manko.
→ Fix: Polling per `setInterval` in einem `useEffect` (alle paar Sekunden neu
laden), Cleanup nicht vergessen. Kein WebSocket nötig für ein Übungsblatt.

### 1.2 Race Condition bei der Teilnahme — `Api/Flugtreffen.php:81`
`teilnehmen()` prüft erst „ist voll?" und fügt dann ein (check-then-insert).
Zwei gleichzeitige Requests können beide am `>= max`-Check vorbei. Für eine
Demo verschmerzbar, aber es ist ein echter Nebenläufigkeits-Bug.
→ Sauber: `UNIQUE`-Constraint auf `(flugtreffen_id, pilot_name)` gibt's
vermutlich schon; ein Kapazitäts-Check gehört zusätzlich in eine Transaktion.

### 1.3 Datum/Zeit von Hand geparst statt Intl — `utils/format.js:6`, `ChatPage.jsx:37`
`formatDatum` zersägt den ISO-String mit `.split('-')`, `zeit()` splittet
`erstellt_am` von Hand. Das ist nachgebautes Standard-Verhalten — `Intl` bzw.
`toLocaleDateString('de-DE')` kann das nativ und lokalisiert. (Im PdfPage wird
`toLocaleDateString` an einer Stelle sogar schon benutzt — inkonsistent.)

### 1.4 Statische Chart-Daten ohne `useMemo` — `DiagrammePage.jsx:91` & `:99`
`teilnehmerData`/`auslastungData`/`levelData` sind memoized — `preisData` und
`marktData` nicht, obwohl sie aus Konstanten kommen. Sie werden bei **jedem**
Render neu ge-`map`t. Winzig, aber inkonsistent zum Rest der Datei.

### 1.5 Namen als React-`key` — `FlugtreffenDetail.jsx:225`
`key={name}` in der Teilnehmerliste bricht, sobald zwei Piloten denselben Namen
eintippen (der Name ist der einzige Identifier im ganzen System). Kein Login,
keine ID → doppelte Keys möglich.

---

## 2. Schleifen im Detail

### 2.1 Der einzige echte Schleifen-Bug: `key={i}` — `PdfPage.jsx:171`

```jsx
{positionen.map((p, i) => (
  <tr key={i}>            // ⚠️ Index als Key
    ...
    <button onClick={() => entfernen(i)}>…</button>
  </tr>
))}
```

`entfernen(index)` filtert per Index (`PdfPage.jsx:26`). Löscht man Position 1
von 3, rutschen die restlichen Einträge auf neue Indizes — React ordnet die
alten DOM-Knoten (inkl. innerem State) den **falschen** Zeilen zu. Man kann
denselben Artikel auch mehrfach hinzufügen, also ist selbst die Artikel-`id`
nicht eindeutig.
→ Fix: beim Hinzufügen eine stabile ID vergeben (`crypto.randomUUID()`) und
danach `key={p.uid}`.

Das ist genau der Fehler, den man in **plain JavaScript nie hätte** — weil es
dort keine Keys gibt (dazu Punkt 2.3).

### 2.2 Die einzige imperative Schleife: `for...of` — `GruppenPage.jsx:19`

```js
const map = new Map()
for (const t of treffen) {
  if (!map.has(t.region)) map.set(t.region, { treffen: 0, piloten: 0 })
  const g = map.get(t.region)
  g.treffen += 1
  g.piloten += t.teilnehmer_anzahl
}
```

Das ist **nicht falsch** — es steckt sauber in `useMemo`, ist reine
Datentransformation, kein DOM. Aber es ist die eine Stelle, wo „plain-JS-Denke"
(manuell akkumulieren) in React lebt. Kompakter geht es mit der nativen
Gruppierung:

```js
const gruppen = Object.groupBy(treffen, (t) => t.region)  // ES2024
// oder .reduce(...) falls Object.groupBy noch nicht verfügbar ist
```

Kein Muss — nur der Hinweis: die imperative Schleife ist hier okay, weil sie
Daten formt, **nicht** UI.

### 2.3 Der Kern: React `.map()` vs. plain-JavaScript-`for`

Genau daran sieht man den Unterschied der beiden Welten. Dieselbe
Teilnehmerliste in beiden Stilen:

**Plain JavaScript — imperative `for`-Schleife + DOM:**
```js
const ul = document.querySelector('#teilnehmer')
ul.innerHTML = ''                        // erst alles platt machen
for (let i = 0; i < liste.length; i++) {
  const li = document.createElement('li')
  li.textContent = liste[i]
  li.addEventListener('click', () => …)  // Listener bei jedem Rebuild neu
  ul.appendChild(li)
}
```

**React — deklaratives `.map()`** (so macht es FlightMeet, `FlugtreffenDetail.jsx:225`):
```jsx
<ul>
  {liste.map((name) => <li key={name}>{name}</li>)}
</ul>
```

| Aspekt | plain JS `for` | React `.map()` |
|---|---|---|
| **Was man schreibt** | *Wie* das DOM sich ändert (Schritt für Schritt) | *Was* am Ende dastehen soll |
| **Update** | manuell `innerHTML=''` + neu bauen | React difft gegen den alten Baum |
| **Identität** | gibt es nicht — alles wird neu erzeugt | über `key` → nur Geändertes wird angefasst |
| **State (Focus, Scroll, Input)** | geht beim Rebuild verloren | bleibt erhalten (dank Keys) |
| **Event-Listener** | bei jedem Rebuild neu binden (Leak-Gefahr) | einmal deklariert, React verwaltet sie |

**Die zentrale Einsicht:** In plain JS ist die `for`-Schleife *der Renderer* —
sie baut das DOM. Ein falscher `key` fällt nicht auf, weil ohnehin alles neu
gebaut wird. In React ist `.map()` nur eine **Beschreibung**; das eigentliche
Rendern macht React über Keys. Deshalb ist der `key={i}`-Bug aus 2.1 ein
*typisch reactspezifischer* Fehler — er entsteht erst durch das deklarative
Modell, das FlightMeet sonst richtig nutzt.

---

## 3. Priorisierte To-Dos

1. **Chat-Polling** einbauen (`ChatPage.jsx`) — größter UX-Effekt.
2. **`key={i}` fixen** (`PdfPage.jsx:171`) — echter Bug, stabile ID vergeben.
3. **Race Condition** bei Teilnahme in eine Transaktion (`Api/Flugtreffen.php:81`).
4. Datum/Zeit auf `Intl`/`toLocaleDateString` vereinheitlichen (`format.js`).
5. Kür: `preisData`/`marktData` memoizen, `GruppenPage` auf `Object.groupBy`.
