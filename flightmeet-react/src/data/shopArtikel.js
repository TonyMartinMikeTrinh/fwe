// Demo-Sortiment für den FlightMeet-Shop (Fuse.js-Fuzzy-Suche & pdf-lib-Rechnung).
// Rein clientseitige Beispieldaten – keine Datenbank nötig.

export const SHOP_ARTIKEL = [
  { id: 1,  name: 'Gleitschirm Skywalk Cumeo',   kategorie: 'Schirme',    preis: 3490, beschreibung: 'Leichter EN-B-Schirm für Genussflieger und Aufsteiger.' },
  { id: 2,  name: 'Gleitschirm Nova Mentor 7',   kategorie: 'Schirme',    preis: 4290, beschreibung: 'Sportlicher High-EN-B mit viel Leistung für Streckenflug.' },
  { id: 3,  name: 'Gleitschirm Ozone Rush 6',    kategorie: 'Schirme',    preis: 3990, beschreibung: 'Vielseitiger EN-B-Allrounder für Thermik und Strecke.' },
  { id: 4,  name: 'Gurtzeug Woody Valley Wani 3',kategorie: 'Gurtzeuge',  preis: 1190, beschreibung: 'Leichtes Reversible-Gurtzeug mit Airbag-Schutz.' },
  { id: 5,  name: 'Gurtzeug Advance Easiness 3', kategorie: 'Gurtzeuge',  preis: 1090, beschreibung: 'Komfortables Hike-and-Fly-Gurtzeug mit Rucksackfunktion.' },
  { id: 6,  name: 'Rettungsschirm Companion SQR',kategorie: 'Rettung',    preis: 690,  beschreibung: 'Quadratische Rettung mit sehr schneller Öffnung.' },
  { id: 7,  name: 'Helm Plusmax Paragliding',    kategorie: 'Helme',      preis: 159,  beschreibung: 'Leichter EN-966-Helm mit guter Belüftung.' },
  { id: 8,  name: 'Vario Skytraxx 2.1',          kategorie: 'Instrumente',preis: 449,  beschreibung: 'Beliebtes Vario mit Höhenmesser und Luftraumwarnung.' },
  { id: 9,  name: 'Vario Flymaster GPS SD',      kategorie: 'Instrumente',preis: 549,  beschreibung: 'Flugcomputer mit GPS-Tracklog und Wettbewerbsfunktionen.' },
  { id: 10, name: 'Flugfunkgerät Yaesu FTA-450L',kategorie: 'Funk',       preis: 289,  beschreibung: 'Handfunkgerät für die Absprache am Startplatz.' },
  { id: 11, name: 'Windsack Premium 150 cm',     kategorie: 'Zubehör',    preis: 39,   beschreibung: 'Reißfester Windsack für die Startplatz-Einschätzung.' },
  { id: 12, name: 'Handschuhe Windstopper',      kategorie: 'Bekleidung', preis: 49,   beschreibung: 'Winddichte Handschuhe für kühle Höhenflüge.' },
  { id: 13, name: 'Flugbrille Polarized',        kategorie: 'Zubehör',    preis: 79,   beschreibung: 'Polarisierte Brille gegen Blendung über den Wolken.' },
  { id: 14, name: 'Packsack Schnellpack 90 L',   kategorie: 'Zubehör',    preis: 59,   beschreibung: 'Großer Packsack für schnelles Zusammenlegen am Landeplatz.' },
]
