// Einheitliche Infobox am Kopf jeder Bibliotheks-Demo-Seite:
// erklärt kurz, was die Bibliothek macht, und zeigt den npm-Installationsbefehl.

export default function BibInfo({ name, icon = 'bi-box', zweck, npm, doku, children }) {
  return (
    <div className="card border-primary shadow-sm mb-4">
      <div className="card-body">
        <h1 className="h3 mb-2">
          <i className={`bi ${icon} text-primary`}></i> {name}
        </h1>
        <p className="mb-3">{zweck}</p>
        {children && <div className="mb-3">{children}</div>}
        <div className="d-flex flex-wrap align-items-center gap-2">
          {npm && (
            <code className="bg-dark text-info px-2 py-1 rounded small">npm install {npm}</code>
          )}
          {doku && (
            <a href={doku} target="_blank" rel="noreferrer" className="btn btn-sm btn-outline-primary">
              <i className="bi bi-box-arrow-up-right"></i> Doku
            </a>
          )}
        </div>
      </div>
    </div>
  )
}
