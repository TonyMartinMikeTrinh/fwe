import { useEffect, useRef, useState } from 'react'
import { Link } from 'react-router-dom'
import { getNachrichten, sendeNachricht } from '../api.js'
import { useUser } from '../context/UserContext.jsx'
import { formatDatum, formatUhrzeit } from '../utils/format.js'

export default function ChatPage() {
  const { auth } = useUser()
  const [nachrichten, setNachrichten] = useState([])
  const [text, setText] = useState('')
  const [fehler, setFehler] = useState(null)
  const endeRef = useRef(null)

  useEffect(() => {
    getNachrichten().then(setNachrichten).catch((e) => setFehler(e.message))
  }, [])

  useEffect(() => {
    endeRef.current?.scrollIntoView({ behavior: 'smooth' })
  }, [nachrichten])

  async function handleSubmit(e) {
    e.preventDefault()
    const inhalt = text.trim()
    if (!inhalt) return
    setFehler(null)
    try {
      const neu = await sendeNachricht(inhalt, auth.token)
      setNachrichten((alt) => [...alt, neu])
      setText('')
    } catch (err) {
      setFehler(err.message)
    }
  }

  function zeit(n) {
    if (!n.erstellt_am) return ''
    const [d, t] = String(n.erstellt_am).split(' ')
    return `${formatDatum(d)} ${formatUhrzeit(t)}`
  }

  return (
    <div className="row justify-content-center">
      <div className="col-lg-8">
        <h1 className="h3 mb-3">
          <i className="bi bi-chat-dots text-primary"></i> Gruppenchat
        </h1>
        {fehler && <div className="alert alert-danger">{fehler}</div>}

        <div className="card shadow-sm">
          <div className="card-body fm-chat-box">
            {nachrichten.length === 0 && (
              <p className="text-muted text-center my-5">
                Noch keine Nachrichten – schreib die erste!
              </p>
            )}
            {nachrichten.map((n) => {
              const eigen = n.autor === auth?.name
              return (
                <div key={n.id} className={`d-flex mb-2 ${eigen ? 'justify-content-end' : ''}`}>
                  <div className={`fm-bubble p-2 px-3 rounded-3 ${eigen ? 'bg-primary text-white' : 'bg-light border'}`}>
                    <div className="small fw-semibold">{n.autor}</div>
                    <div>{n.text}</div>
                    <div className={`small ${eigen ? 'text-white-50' : 'text-muted'}`}>{zeit(n)}</div>
                  </div>
                </div>
              )
            })}
            <div ref={endeRef}></div>
          </div>
          <div className="card-footer bg-white">
            {auth ? (
              <form onSubmit={handleSubmit} className="d-flex gap-2">
                <input
                  className="form-control"
                  placeholder={`Nachricht als ${auth.name}…`}
                  value={text}
                  onChange={(e) => setText(e.target.value)}
                />
                <button className="btn btn-primary" type="submit">
                  <i className="bi bi-send"></i> Senden
                </button>
              </form>
            ) : (
              <div className="text-center text-muted py-2">
                <Link to="/login">Anmelden</Link>, um im Chat zu schreiben.
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}
