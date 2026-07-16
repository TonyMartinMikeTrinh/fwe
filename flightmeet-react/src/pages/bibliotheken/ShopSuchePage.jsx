import { useMemo, useState } from 'react'
import Fuse from 'fuse.js'
import { SHOP_ARTIKEL } from '../../data/shopArtikel.js'
import BibInfo from '../../components/BibInfo.jsx'

// Fuse.js-Demo: Fuzzy-Suche über das Shop-Sortiment. Findet Treffer auch bei
// Tippfehlern, weil Fuse approximativ (nicht exakt) matcht.

export default function ShopSuchePage() {
  const [query, setQuery] = useState('')

  // Fuse-Index nur einmal aufbauen.
  const fuse = useMemo(
    () =>
      new Fuse(SHOP_ARTIKEL, {
        keys: ['name', 'kategorie', 'beschreibung'],
        threshold: 0.4, // 0 = exakt, 1 = alles; 0.4 toleriert Tippfehler
        includeScore: true,
      }),
    [],
  )

  // Ohne Suchbegriff alle Artikel zeigen, sonst die Fuse-Treffer (nach Relevanz).
  const ergebnisse = useMemo(() => {
    const q = query.trim()
    if (!q) return SHOP_ARTIKEL.map((item) => ({ item, score: null }))
    return fuse.search(q)
  }, [query, fuse])

  return (
    <div>
      <BibInfo
        name="Fuse.js"
        icon="bi-search"
        zweck="Fuse.js ist eine leichte Fuzzy-Search-Bibliothek ganz ohne Abhängigkeiten. Sie durchsucht Listen unscharf – perfekt für eine Shop-Suche, die auch bei Vertippern Treffer liefert."
        npm="fuse.js"
        doku="https://www.fusejs.io/"
      >
        <p className="mb-0 text-muted">
          Tipp: Probiere absichtlich einen Tippfehler wie{' '}
          <button className="btn btn-sm btn-outline-secondary py-0" onClick={() => setQuery('gleitschim')}>
            „gleitschim"
          </button>{' '}
          oder{' '}
          <button className="btn btn-sm btn-outline-secondary py-0" onClick={() => setQuery('varjo')}>
            „varjo"
          </button>{' '}
          – Fuse findet trotzdem das Richtige.
        </p>
      </BibInfo>

      <div className="input-group input-group-lg mb-4">
        <span className="input-group-text">
          <i className="bi bi-search"></i>
        </span>
        <input
          className="form-control"
          placeholder="Im Shop suchen (z. B. Schirm, Helm, Vario)…"
          value={query}
          onChange={(e) => setQuery(e.target.value)}
          autoFocus
        />
        {query && (
          <button className="btn btn-outline-secondary" onClick={() => setQuery('')}>
            <i className="bi bi-x-lg"></i>
          </button>
        )}
      </div>

      <p className="text-muted">{ergebnisse.length} Treffer</p>

      <div className="row g-3">
        {ergebnisse.map(({ item, score }) => (
          <div className="col-md-6 col-lg-4" key={item.id}>
            <div className="card h-100 shadow-sm">
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-start mb-2">
                  <span className="badge text-bg-light">{item.kategorie}</span>
                  {score !== null && (
                    <span className="badge text-bg-info" title="Fuse-Score: kleiner = besser">
                      {(1 - score).toFixed(2)}
                    </span>
                  )}
                </div>
                <h2 className="h6">{item.name}</h2>
                <p className="text-muted small mb-2">{item.beschreibung}</p>
                <strong className="text-primary">{item.preis.toLocaleString('de-DE')} €</strong>
              </div>
            </div>
          </div>
        ))}
        {ergebnisse.length === 0 && (
          <div className="col-12">
            <div className="alert alert-info">Keine Artikel gefunden.</div>
          </div>
        )}
      </div>
    </div>
  )
}
