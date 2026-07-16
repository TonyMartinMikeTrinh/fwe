import { useEffect, useRef, useState } from 'react'

// Baut das isolierte HTML-Dokument für den Sandbox-iframe. Das generierte JS
// registriert laut System-Prompt selbst einen 'message'-Listener und bekommt
// die Daten ausschließlich darüber (e.data.data) – kein direkter Datenzugriff.
function baueDokument(page) {
  return `<!doctype html>
<html lang="de"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>body{font-family:system-ui,-apple-system,sans-serif;margin:0;padding:1rem}${page.css || ''}</style>
</head><body>
${page.html || ''}
<script>
try {
${page.js || ''}
} catch (e) {
  document.body.insertAdjacentHTML('beforeend',
    '<pre style="color:#b00;white-space:pre-wrap">JS-Fehler: ' + String(e) + '</pre>');
}
</script>
</body></html>`
}

/**
 * Rendert eine generierte Seite in einem <iframe sandbox="allow-scripts">.
 * KEIN allow-same-origin → der generierte Code hat keinen Zugriff auf die
 * Haupt-App, Cookies, localStorage oder die API-Origin. Daten der dataSource
 * werden vom Parent geladen und ausschließlich per postMessage hineingereicht.
 *
 * Jede Seite bekommt einen eigenen Route-Eintrag → beim Navigieren wird diese
 * Komponente neu gemountet, der State (daten) startet also frisch.
 */
export default function DynamicPage({ page }) {
  const iframeRef = useRef(null)
  const [daten, setDaten] = useState(null)
  const [fehler, setFehler] = useState(null)

  // Daten der dataSource laden (im Parent, gleiche Origin wie die App).
  useEffect(() => {
    if (!page.dataSource) {
      return
    }
    let aktiv = true
    // dataSource kommt aus dem Gateway-Katalog und ist bereits service-korrekt
    // (Dev: /api/... via Proxy; Prod: konfigurierte Service-URL).
    fetch(page.dataSource)
      .then((r) => (r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status))))
      .then((d) => aktiv && setDaten(d))
      .catch((e) => aktiv && setFehler(e.message))
    return () => {
      aktiv = false
    }
  }, [page.dataSource])

  // Sobald die Daten geladen sind, in den iframe posten (Sandbox-Origin → '*').
  useEffect(() => {
    if (iframeRef.current?.contentWindow && daten !== null) {
      iframeRef.current.contentWindow.postMessage({ data: daten }, '*')
    }
  }, [daten])

  // Zweiter Post-Weg: falls die Daten schon vor dem iframe-Load da sind.
  const postenBeiLoad = () => {
    if (iframeRef.current?.contentWindow && daten !== null) {
      iframeRef.current.contentWindow.postMessage({ data: daten }, '*')
    }
  }

  return (
    <div>
      {fehler && (
        <div className="alert alert-warning">Daten konnten nicht geladen werden: {fehler}</div>
      )}
      <iframe
        ref={iframeRef}
        title={page.id}
        sandbox="allow-scripts"
        srcDoc={baueDokument(page)}
        onLoad={postenBeiLoad}
        style={{ width: '100%', minHeight: '70vh', border: 0 }}
      />
    </div>
  )
}
