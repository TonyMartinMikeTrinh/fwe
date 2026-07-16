import { useState } from 'react'
import { useNavigate, Link } from 'react-router-dom'
import { useForm } from 'react-hook-form'
import { zodResolver } from '@hookform/resolvers/zod'
import { z } from 'zod'
import { createFlugtreffen } from '../api.js'

// Validierung als Zod-Schema, per zodResolver an React Hook Form angebunden –
// gleiche Technik wie in der Bibliotheks-Demo (FormularPage).
const schema = z.object({
  titel: z.string().min(3, 'Mindestens 3 Zeichen.'),
  flugspot: z.string().min(2, 'Mindestens 2 Zeichen.'),
  region: z.string().min(2, 'Mindestens 2 Zeichen.'),
  datum: z.string().min(1, 'Bitte ein Datum wählen.'),
  uhrzeit: z.string().min(1, 'Bitte eine Uhrzeit wählen.'),
  erfahrungslevel: z.enum(['Anfänger', 'Fortgeschritten', 'Profi']),
  max_teilnehmer: z.coerce
    .number({ error: 'Bitte eine Zahl angeben.' })
    .int('Bitte eine ganze Zahl angeben.')
    .min(1, 'Mindestens 1.')
    .max(100, 'Höchstens 100.'),
  beschreibung: z.string(),
})

const LEER = {
  titel: '',
  flugspot: '',
  region: '',
  datum: '',
  uhrzeit: '',
  erfahrungslevel: 'Anfänger',
  max_teilnehmer: 8,
  beschreibung: '',
}

export default function FlugtreffenFormular() {
  const navigate = useNavigate()
  const [fehler, setFehler] = useState(null)

  const {
    register,
    handleSubmit,
    formState: { errors, isSubmitting },
  } = useForm({ resolver: zodResolver(schema), mode: 'onTouched', defaultValues: LEER })

  // Hilfsklasse: rot umranden, sobald ein Feld einen Fehler hat.
  const cls = (feld, basis = 'form-control') => basis + (errors[feld] ? ' is-invalid' : '')

  async function onSubmit(daten) {
    setFehler(null)
    try {
      const neu = await createFlugtreffen(daten)
      navigate(`/flugtreffen/${neu.id}`)
    } catch (err) {
      setFehler(err.message)
    }
  }

  return (
    <div className="row justify-content-center">
      <div className="col-lg-8">
        <h1 className="h3 mb-4">
          <i className="bi bi-plus-circle text-primary"></i> Neues Flugtreffen
        </h1>
        <div className="card shadow-sm">
          <div className="card-body">
            {fehler && <div className="alert alert-danger">{fehler}</div>}
            <form onSubmit={handleSubmit(onSubmit)} className="row g-3" noValidate>
              <div className="col-md-8">
                <label className="form-label">Titel *</label>
                <input className={cls('titel')} {...register('titel')} />
                {errors.titel && <div className="invalid-feedback">{errors.titel.message}</div>}
              </div>
              <div className="col-md-4">
                <label className="form-label">Erfahrungslevel *</label>
                <select className={cls('erfahrungslevel', 'form-select')} {...register('erfahrungslevel')}>
                  <option>Anfänger</option>
                  <option>Fortgeschritten</option>
                  <option>Profi</option>
                </select>
              </div>
              <div className="col-md-6">
                <label className="form-label">Flugspot *</label>
                <input className={cls('flugspot')} {...register('flugspot')} />
                {errors.flugspot && <div className="invalid-feedback">{errors.flugspot.message}</div>}
              </div>
              <div className="col-md-6">
                <label className="form-label">Region *</label>
                <input className={cls('region')} {...register('region')} />
                {errors.region && <div className="invalid-feedback">{errors.region.message}</div>}
              </div>
              <div className="col-md-4">
                <label className="form-label">Datum *</label>
                <input type="date" className={cls('datum')} {...register('datum')} />
                {errors.datum && <div className="invalid-feedback">{errors.datum.message}</div>}
              </div>
              <div className="col-md-4">
                <label className="form-label">Uhrzeit *</label>
                <input type="time" className={cls('uhrzeit')} {...register('uhrzeit')} />
                {errors.uhrzeit && <div className="invalid-feedback">{errors.uhrzeit.message}</div>}
              </div>
              <div className="col-md-4">
                <label className="form-label">Max. Teilnehmer *</label>
                <input type="number" min="1" className={cls('max_teilnehmer')} {...register('max_teilnehmer')} />
                {errors.max_teilnehmer && (
                  <div className="invalid-feedback">{errors.max_teilnehmer.message}</div>
                )}
              </div>
              <div className="col-12">
                <label className="form-label">Beschreibung</label>
                <textarea className="form-control" rows="4" {...register('beschreibung')}></textarea>
              </div>
              <div className="col-12 d-flex gap-2">
                <button type="submit" className="btn btn-primary" disabled={isSubmitting}>
                  {isSubmitting ? 'Speichern…' : 'Flugtreffen anlegen'}
                </button>
                <Link to="/flugtreffen" className="btn btn-outline-secondary">Abbrechen</Link>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  )
}
