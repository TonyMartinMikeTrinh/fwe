// Kleine Formatierungs-Helfer für Datum/Uhrzeit aus der API (ISO-Format).

export function formatDatum(iso) {
  if (!iso) return ''
  const teile = String(iso).split('-')
  if (teile.length !== 3) return iso
  const [jahr, monat, tag] = teile
  return `${tag}.${monat}.${jahr}`
}

export function formatUhrzeit(zeit) {
  if (!zeit) return ''
  return String(zeit).slice(0, 5) // HH:MM
}
