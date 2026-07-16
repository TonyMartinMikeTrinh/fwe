-- ====================================================================
-- FlightMeet — Datenbankschema + Demo-Daten (Übungsblatt 3, Gruppe A)
-- Einspielen z. B. mit:
--   mysql -u team18 -p db_team18 < sql/flightmeet.sql
-- oder über phpMyAdmin importieren.
-- ====================================================================

SET NAMES utf8mb4;

DROP TABLE IF EXISTS teilnahmen;
DROP TABLE IF EXISTS nachrichten;
DROP TABLE IF EXISTS flugtreffen;
DROP TABLE IF EXISTS ui_config;

CREATE TABLE flugtreffen (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    titel           VARCHAR(150) NOT NULL,
    flugspot        VARCHAR(150) NOT NULL,
    region          VARCHAR(100) NOT NULL,
    datum           DATE NOT NULL,
    uhrzeit         TIME NOT NULL,
    erfahrungslevel VARCHAR(20) NOT NULL DEFAULT 'Anfänger',
    beschreibung    TEXT NULL,
    max_teilnehmer  INT NOT NULL DEFAULT 10,
    status          VARCHAR(20) NOT NULL DEFAULT 'offen',
    erstellt_am     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE teilnahmen (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    flugtreffen_id INT NOT NULL,
    pilot_name     VARCHAR(100) NOT NULL,
    erstellt_am    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_teilnahme_treffen FOREIGN KEY (flugtreffen_id)
        REFERENCES flugtreffen (id) ON DELETE CASCADE,
    UNIQUE KEY uniq_treffen_pilot (flugtreffen_id, pilot_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE nachrichten (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    autor       VARCHAR(100) NOT NULL,
    text        TEXT NOT NULL,
    erstellt_am DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- KI-generierte, geräteübergreifend persistierte UI-Konfiguration.
-- Immer höchstens eine Zeile mit is_active = 1; alte bleiben als Historie.
CREATE TABLE ui_config (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    navigation JSON,
    pages      JSON,
    is_active  BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------------------
-- Demo-Flugtreffen
-- --------------------------------------------------------------------
INSERT INTO flugtreffen (titel, flugspot, region, datum, uhrzeit, erfahrungslevel, beschreibung, max_teilnehmer, status) VALUES
('Morgenthermik am Hochfelln', 'Hochfelln',  'Chiemgau', '2026-07-12', '08:30:00', 'Fortgeschritten', 'Frühaufsteher-Flug bei ruhiger Morgenthermik. Treffpunkt an der Talstation der Seilbahn.', 6,  'offen'),
('Anfängertreffen Tegelberg',  'Tegelberg',  'Allgäu',   '2026-07-15', '10:00:00', 'Anfänger',        'Entspannter Übungstag für Einsteiger mit erfahrener Begleitung am Übungshang.',              8,  'offen'),
('XC-Flug Wasserkuppe',        'Wasserkuppe','Rhön',     '2026-07-20', '11:00:00', 'Profi',           'Streckenflug-Versuch bei guter Vorhersage. Bitte GPS-Tracker und Funkgerät mitbringen.',     5,  'offen'),
('Sonnenuntergangsflug Stubai','Elfer',      'Tirol',    '2026-07-22', '18:30:00', 'Fortgeschritten', 'Ruhiger Abendflug mit Bergpanorama über dem Stubaital.',                                     10, 'offen'),
('Küstensoaring Sylt',         'Rotes Kliff','Nordsee',  '2026-08-01', '13:00:00', 'Anfänger',        'Soaring an der Steilküste bei stabilem Seewind. Wetterabhängig.',                            4,  'offen');

-- --------------------------------------------------------------------
-- Demo-Teilnahmen (Treffen 3 wird damit voll: 5/5)
-- --------------------------------------------------------------------
INSERT INTO teilnahmen (flugtreffen_id, pilot_name) VALUES
(1, 'Lena Vogt'), (1, 'Max Berger'),
(2, 'Sophie Wind'),
(3, 'Jonas Adler'), (3, 'Mara Falk'), (3, 'Tim Horn'), (3, 'Eva Stark'), (3, 'Nils Roth');

UPDATE flugtreffen SET status = 'voll' WHERE id = 3;

-- --------------------------------------------------------------------
-- Demo-Chat
-- --------------------------------------------------------------------
INSERT INTO nachrichten (autor, text) VALUES
('Lena Vogt',   'Servus zusammen! Wer ist morgen am Hochfelln dabei?'),
('Max Berger',  'Ich bin dabei, das Wetter sieht top aus.'),
('Sophie Wind', 'Viel Spaß euch! Ich übe noch am Tegelberg.');
