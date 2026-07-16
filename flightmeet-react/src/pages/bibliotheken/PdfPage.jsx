import { useState } from 'react'
import { PDFDocument, StandardFonts, rgb } from 'pdf-lib'
import { SHOP_ARTIKEL } from '../../data/shopArtikel.js'
import BibInfo from '../../components/BibInfo.jsx'

// pdf-lib-Demo: erzeugt aus den eingegebenen Rechnungsdaten clientseitig ein
// echtes PDF (ganz ohne Server) und bietet es zum Download an.

const eur = (n) => n.toLocaleString('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })

export default function PdfPage() {
  const [kunde, setKunde] = useState('')
  const [artikelId, setArtikelId] = useState(SHOP_ARTIKEL[0].id)
  const [menge, setMenge] = useState(1)
  const [positionen, setPositionen] = useState([])
  const [fehler, setFehler] = useState(null)

  const summe = positionen.reduce((s, p) => s + p.preis * p.menge, 0)

  function hinzufuegen() {
    const artikel = SHOP_ARTIKEL.find((a) => a.id === Number(artikelId))
    if (!artikel || menge < 1) return
    setPositionen((p) => [...p, { ...artikel, menge: Number(menge) }])
  }

  function entfernen(index) {
    setPositionen((p) => p.filter((_, i) => i !== index))
  }

  async function pdfErzeugen() {
    setFehler(null)
    try {
      const doc = await PDFDocument.create()
      const page = doc.addPage([595, 842]) // A4 (Punkte)
      const font = await doc.embedFont(StandardFonts.Helvetica)
      const fett = await doc.embedFont(StandardFonts.HelveticaBold)
      const blau = rgb(0.05, 0.43, 0.99)
      let y = 800

      const text = (s, x, yy, f = font, size = 11, color = rgb(0, 0, 0)) =>
        page.drawText(String(s), { x, y: yy, size, font: f, color })

      // Kopf
      text('FlightMeet Shop', 50, y, fett, 22, blau)
      text('Rechnung', 50, (y -= 28), fett, 16)
      text('Datum: ' + new Date().toLocaleDateString('de-DE'), 400, y, font, 11)
      text('Kunde: ' + (kunde || '—'), 50, (y -= 30), font, 12)

      // Tabellenkopf
      y -= 35
      text('Artikel', 50, y, fett)
      text('Menge', 330, y, fett)
      text('Einzel (EUR)', 390, y, fett)
      text('Summe (EUR)', 490, y, fett)
      y -= 6
      page.drawLine({ start: { x: 50, y }, end: { x: 560, y }, thickness: 1, color: blau })

      // Positionen
      positionen.forEach((p) => {
        y -= 22
        text(p.name.length > 40 ? p.name.slice(0, 39) + '…' : p.name, 50, y)
        text(p.menge, 340, y)
        text(eur(p.preis), 400, y)
        text(eur(p.preis * p.menge), 500, y)
      })

      // Summe
      y -= 14
      page.drawLine({ start: { x: 50, y }, end: { x: 560, y }, thickness: 0.5 })
      y -= 24
      text('Gesamtbetrag:', 390, y, fett, 13)
      text(eur(summe) + ' EUR', 500, y, fett, 13)

      text('Vielen Dank für deinen Einkauf bei FlightMeet!', 50, 60, font, 10, rgb(0.4, 0.4, 0.4))

      const bytes = await doc.save()
      const blob = new Blob([bytes], { type: 'application/pdf' })
      const url = URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = 'flightmeet-rechnung.pdf'
      a.click()
      URL.revokeObjectURL(url)
    } catch (e) {
      setFehler(e.message)
    }
  }

  return (
    <div className="row justify-content-center">
      <div className="col-lg-10">
        <BibInfo
          name="pdf-lib"
          icon="bi-file-earmark-pdf"
          zweck="pdf-lib erstellt und bearbeitet PDFs vollständig im Browser – ohne Server. Hier bauen wir aus den Positionen eine herunterladbare Rechnung; genauso lassen sich bestehende PDF-Formulare auslesen und ausfüllen."
          npm="pdf-lib"
          doku="https://pdf-lib.js.org/"
        >
          <p className="mb-0 text-muted">
            Stelle eine Rechnung zusammen und klicke auf <strong>„Rechnung als PDF"</strong> – das
            PDF wird im Browser generiert und heruntergeladen.
          </p>
        </BibInfo>

        {fehler && <div className="alert alert-danger">{fehler}</div>}

        <div className="card shadow-sm mb-4">
          <div className="card-body row g-3 align-items-end">
            <div className="col-md-4">
              <label className="form-label">Kundenname</label>
              <input
                className="form-control"
                value={kunde}
                onChange={(e) => setKunde(e.target.value)}
                placeholder="z. B. Lena Vogt"
              />
            </div>
            <div className="col-md-4">
              <label className="form-label">Artikel</label>
              <select
                className="form-select"
                value={artikelId}
                onChange={(e) => setArtikelId(e.target.value)}
              >
                {SHOP_ARTIKEL.map((a) => (
                  <option key={a.id} value={a.id}>
                    {a.name} ({eur(a.preis)} €)
                  </option>
                ))}
              </select>
            </div>
            <div className="col-md-2">
              <label className="form-label">Menge</label>
              <input
                type="number"
                min="1"
                className="form-control"
                value={menge}
                onChange={(e) => setMenge(e.target.value)}
              />
            </div>
            <div className="col-md-2">
              <button className="btn btn-outline-primary w-100" onClick={hinzufuegen}>
                <i className="bi bi-plus-lg"></i> Position
              </button>
            </div>
          </div>
        </div>

        <div className="card shadow-sm">
          <div className="card-body">
            <table className="table align-middle">
              <thead>
                <tr>
                  <th>Artikel</th>
                  <th className="text-end">Menge</th>
                  <th className="text-end">Einzelpreis</th>
                  <th className="text-end">Summe</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                {positionen.length === 0 && (
                  <tr>
                    <td colSpan="5" className="text-muted text-center">
                      Noch keine Positionen – oben hinzufügen.
                    </td>
                  </tr>
                )}
                {positionen.map((p, i) => (
                  <tr key={i}>
                    <td>{p.name}</td>
                    <td className="text-end">{p.menge}</td>
                    <td className="text-end">{eur(p.preis)} €</td>
                    <td className="text-end">{eur(p.preis * p.menge)} €</td>
                    <td className="text-end">
                      <button className="btn btn-sm btn-outline-danger" onClick={() => entfernen(i)}>
                        <i className="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
              <tfoot>
                <tr>
                  <th colSpan="3" className="text-end">
                    Gesamt
                  </th>
                  <th className="text-end">{eur(summe)} €</th>
                  <th></th>
                </tr>
              </tfoot>
            </table>

            <button
              className="btn btn-primary"
              onClick={pdfErzeugen}
              disabled={positionen.length === 0}
            >
              <i className="bi bi-file-earmark-arrow-down"></i> Rechnung als PDF
            </button>
          </div>
        </div>
      </div>
    </div>
  )
}
