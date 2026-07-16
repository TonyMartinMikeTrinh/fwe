import { useState } from 'react'
import { useForm } from 'react-hook-form'
import { zodResolver } from '@hookform/resolvers/zod'
import { z } from 'zod'
import BibInfo from '../../components/BibInfo.jsx'

// React-Hook-Form-Demo mit Zod: Anmeldeformular zum Probefliegen. Die Validierungs-
// regeln liegen in einem Zod-Schema und werden über den zodResolver an React Hook Form
// angebunden – ein schema-basierter Ansatt statt einzelner register-Regeln.

const schema = z.object({
  name: z.string().min(3, 'Mindestens 3 Zeichen.'),
  email: z.email({ error: 'Keine gültige E-Mail-Adresse.' }),
  plz: z.string().regex(/^[0-9]{5}$/, 'Genau 5 Ziffern.'),
  level: z.enum(['Anfänger', 'Fortgeschritten', 'Profi'], { error: 'Bitte ein Level wählen.' }),
  anzahl: z.coerce
    .number({ error: 'Bitte eine Zahl angeben.' })
    .min(1, 'Mindestens 1.')
    .max(5, 'Höchstens 5.'),
  wunschtermin: z.string().min(1, 'Bitte ein Datum wählen.'),
  agb: z.literal(true, { error: 'Bitte bestätigen.' }),
})

const LEER = {
  name: '',
  email: '',
  plz: '',
  level: '',
  anzahl: '',
  wunschtermin: '',
  agb: false,
}

export default function FormularPage() {
  const {
    register,
    handleSubmit,
    reset,
    formState: { errors, isSubmitSuccessful },
  } = useForm({ resolver: zodResolver(schema), mode: 'onTouched', defaultValues: LEER })

  const [gesendet, setGesendet] = useState(null)

  const onSubmit = (daten) => {
    // Kein Backend – wir zeigen die validierten Daten als Bestätigung an.
    setGesendet(daten)
  }

  // Hilfsklasse: rot umranden, sobald ein Feld einen Fehler hat.
  const cls = (feld, basis = 'form-control') => basis + (errors[feld] ? ' is-invalid' : '')

  return (
    <div className="row justify-content-center">
      <div className="col-lg-9">
        <BibInfo
          name="React Hook Form + Zod"
          icon="bi-ui-checks"
          zweck="React Hook Form verwaltet den Formular-State performant über unkontrollierte Inputs. Die Validierung definieren wir als Zod-Schema und binden es per zodResolver an – ein typsicherer, schema-basierter Ansatz."
          npm="react-hook-form zod @hookform/resolvers"
          doku="https://react-hook-form.com/get-started#SchemaValidation"
        >
          <p className="mb-0 text-muted">
            Sende das Formular leer ab, um die <strong>Zod-Validierung</strong> in Aktion zu sehen.
            Die Regeln (min, email, regex, enum, literal) stehen gebündelt im{' '}
            <code>schema</code>-Objekt.
          </p>
        </BibInfo>

        {gesendet && isSubmitSuccessful && (
          <div className="alert alert-success">
            <h2 className="h6">
              <i className="bi bi-check-circle"></i> Anmeldung erfasst
            </h2>
            <p className="mb-0">
              Danke, {gesendet.name}! Wir haben dich für <strong>{gesendet.anzahl}</strong>{' '}
              Probeflug/Probeflüge am <strong>{gesendet.wunschtermin}</strong> vorgemerkt und melden
              uns an {gesendet.email}.
            </p>
          </div>
        )}

        <div className="card shadow-sm">
          <div className="card-body">
            <form onSubmit={handleSubmit(onSubmit)} className="row g-3" noValidate>
              <div className="col-md-6">
                <label className="form-label">Name *</label>
                <input className={cls('name')} {...register('name')} />
                {errors.name && <div className="invalid-feedback">{errors.name.message}</div>}
              </div>

              <div className="col-md-6">
                <label className="form-label">E-Mail *</label>
                <input className={cls('email')} {...register('email')} />
                {errors.email && <div className="invalid-feedback">{errors.email.message}</div>}
              </div>

              <div className="col-md-4">
                <label className="form-label">PLZ *</label>
                <input className={cls('plz')} {...register('plz')} />
                {errors.plz && <div className="invalid-feedback">{errors.plz.message}</div>}
              </div>

              <div className="col-md-4">
                <label className="form-label">Erfahrungslevel *</label>
                <select className={cls('level', 'form-select')} defaultValue="" {...register('level')}>
                  <option value="" disabled>
                    Bitte wählen…
                  </option>
                  <option>Anfänger</option>
                  <option>Fortgeschritten</option>
                  <option>Profi</option>
                </select>
                {errors.level && <div className="invalid-feedback">{errors.level.message}</div>}
              </div>

              <div className="col-md-4">
                <label className="form-label">Anzahl Probeflüge *</label>
                <input type="number" className={cls('anzahl')} {...register('anzahl')} />
                {errors.anzahl && <div className="invalid-feedback">{errors.anzahl.message}</div>}
              </div>

              <div className="col-md-6">
                <label className="form-label">Wunschtermin *</label>
                <input type="date" className={cls('wunschtermin')} {...register('wunschtermin')} />
                {errors.wunschtermin && (
                  <div className="invalid-feedback">{errors.wunschtermin.message}</div>
                )}
              </div>

              <div className="col-md-6 d-flex align-items-center pt-md-4">
                <div className="form-check">
                  <input
                    type="checkbox"
                    id="agb"
                    className={cls('agb', 'form-check-input')}
                    {...register('agb')}
                  />
                  <label className="form-check-label" htmlFor="agb">
                    Ich akzeptiere die Teilnahmebedingungen *
                  </label>
                  {errors.agb && <div className="invalid-feedback">{errors.agb.message}</div>}
                </div>
              </div>

              <div className="col-12 d-flex gap-2">
                <button type="submit" className="btn btn-primary">
                  Anmeldung absenden
                </button>
                <button
                  type="button"
                  className="btn btn-outline-secondary"
                  onClick={() => {
                    reset()
                    setGesendet(null)
                  }}
                >
                  Zurücksetzen
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  )
}
