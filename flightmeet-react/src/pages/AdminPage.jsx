import UmsatzReport from '../components/UmsatzReport.jsx'
import PersonenVerwaltung from '../components/PersonenVerwaltung.jsx'

// Admin-Ansicht für die Vorlesungs-Daten (fwe.sql): Umsatz-Report + Personen-CRUD.
export default function AdminPage() {
  return (
    <div>
      <h1 className="h3 mb-4">
        <i className="bi bi-shield-lock text-primary"></i> Admin
      </h1>

      <UmsatzReport />
      <hr className="my-4" />
      <PersonenVerwaltung />
    </div>
  )
}
