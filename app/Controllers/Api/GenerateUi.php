<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\UiConfigValidator;
use CodeIgniter\API\ResponseTrait;
use Config\Services;

/**
 * Zentraler Endpunkt der Dynamic-UI-Schicht.
 *
 * GET  /api/services      – maschinenlesbarer Katalog aller Services (Endpunkte
 *                           + JSON-Struktur). Serverseitige Single Source of
 *                           Truth; wird sowohl an Gemini geschickt als auch vom
 *                           Frontend zur Anzeige genutzt.
 * POST /api/generate-ui   – nimmt einen Prompt, schickt Prompt + Katalog an
 *                           Gemini, validiert die Antwort und gibt die
 *                           generierte {navigation, pages}-Struktur zurück.
 *
 * Der Gemini-Key steht ausschließlich in .env (gemini.apiKey) und wird nie an
 * das Frontend ausgeliefert.
 */
class GenerateUi extends BaseController
{
    use ResponseTrait;

    /**
     * GET /api/services — Katalog aller verfügbaren Services.
     */
    public function katalog()
    {
        return $this->respond($this->serviceKatalog());
    }

    /**
     * POST /api/generate-ui — UI aus Prompt generieren lassen.
     */
    public function index()
    {
        $prompt = trim((string) ($this->request->getJSON(true)['prompt'] ?? ''));
        if ($prompt === '') {
            return $this->failValidationErrors(['prompt' => 'Bitte einen Prompt angeben.']);
        }

        $key = env('gemini.apiKey') ?: config('Gemini')->apiKey;
        if (! $key) {
            return $this->fail('Gemini ist nicht konfiguriert (gemini.apiKey fehlt).', 503);
        }

        try {
            $text = $this->frageGemini($prompt, (string) $key);
        } catch (\Throwable $e) {
            return $this->fail('Gemini-Anfrage fehlgeschlagen: ' . $e->getMessage(), 502);
        }

        $config = $this->normalisierePfade(json_decode($text, true));
        $fehler = UiConfigValidator::pruefe($config);
        if ($fehler !== null) {
            return $this->fail('Gemini-Antwort ungültig: ' . $fehler, 422);
        }

        return $this->respond([
            'navigation' => $config['navigation'],
            'pages'      => $config['pages'],
        ]);
    }

    /**
     * Ruft die Gemini-REST-API auf und liefert den generierten JSON-Text.
     *
     * @throws \RuntimeException bei HTTP-Fehlern oder leerer Antwort.
     */
    private function frageGemini(string $prompt, string $key): string
    {
        $model = env('gemini.model') ?: (config('Gemini')->model ?: 'gemini-flash-latest');
        $url   = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $client = Services::curlrequest(['timeout' => 60]);
        $res    = $client->post($url, [
            'headers' => [
                'Content-Type'   => 'application/json',
                'x-goog-api-key' => $key,
            ],
            'json' => [
                'systemInstruction' => ['parts' => [['text' => $this->systemPrompt()]]],
                'contents'          => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
                'generationConfig'  => [
                    'responseMimeType' => 'application/json',
                    'responseSchema'   => $this->antwortSchema(),
                    'temperature'      => 0.7,
                ],
            ],
            'http_errors' => false,
        ]);

        $daten = json_decode($res->getBody(), true);

        if ($res->getStatusCode() >= 400) {
            throw new \RuntimeException($daten['error']['message'] ?? ('HTTP ' . $res->getStatusCode()));
        }

        $text = $daten['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if ($text === '') {
            throw new \RuntimeException('Leere Antwort von Gemini.');
        }

        return $text;
    }

    /**
     * Ergänzt fehlende führende "/" in allen navigation- und pages-Pfaden.
     * Gemini vergisst den Slash gelegentlich – kein Grund, die ganze Antwort zu verwerfen.
     */
    private function normalisierePfade(mixed $config): mixed
    {
        if (! is_array($config)) {
            return $config;
        }

        foreach (['navigation', 'pages'] as $key) {
            if (! isset($config[$key]) || ! is_array($config[$key])) {
                continue;
            }
            foreach ($config[$key] as &$eintrag) {
                if (is_array($eintrag) && isset($eintrag['path']) && is_string($eintrag['path']) && $eintrag['path'] !== '' && $eintrag['path'][0] !== '/') {
                    $eintrag['path'] = '/' . ltrim($eintrag['path'], '/');
                }
            }
            unset($eintrag);
        }

        return $config;
    }

    /**
     * Response-Schema (structured output) – erzwingt gültiges {navigation, pages}-JSON.
     * Verhindert die gelegentlich fehlerhaften Klammern des Modells im reinen JSON-Modus.
     */
    private function antwortSchema(): array
    {
        $navEintrag = [
            'type'       => 'object',
            'properties' => [
                'id'    => ['type' => 'string'],
                'label' => ['type' => 'string'],
                'path'  => ['type' => 'string'],
            ],
            'required'   => ['id', 'label', 'path'],
        ];

        $seite = [
            'type'       => 'object',
            'properties' => [
                'id'         => ['type' => 'string'],
                'path'       => ['type' => 'string'],
                'dataSource' => ['type' => 'string'],
                'html'       => ['type' => 'string'],
                'css'        => ['type' => 'string'],
                'js'         => ['type' => 'string'],
            ],
            'required'   => ['id', 'path', 'html'],
        ];

        return [
            'type'       => 'object',
            'properties' => [
                'navigation' => ['type' => 'array', 'items' => $navEintrag],
                'pages'      => ['type' => 'array', 'items' => $seite],
            ],
            'required'   => ['navigation', 'pages'],
        ];
    }

    /**
     * Systeminstruktion: erklärt Zielformat + Sandbox-Regeln + Service-Katalog.
     */
    private function systemPrompt(): string
    {
        $katalog = json_encode(
            $this->serviceKatalog(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        return <<<PROMPT
            Du bist ein UI-Generator für die React-App „FlightMeet" (Community-Plattform
            für Gleitschirmflieger). Erzeuge aus dem Nutzer-Prompt eine komplette, in sich
            geschlossene Oberfläche.

            Antworte AUSSCHLIESSLICH mit einem JSON-Objekt in exakt diesem Format:
            {
              "navigation": [ { "id": "home", "label": "Start", "path": "/" } ],
              "pages": [
                {
                  "id": "home",
                  "path": "/",
                  "dataSource": "/api/flugtreffen",
                  "html": "<vollständiges HTML für den Seiteninhalt>",
                  "css": "<optionales CSS>",
                  "js": "<optionales JS>"
                }
              ]
            }

            Wichtige Regeln:
            - Jede Seite wird in einem <iframe sandbox="allow-scripts"> gerendert. Es gibt
              KEINEN Zugriff auf das Eltern-Dokument, Cookies oder localStorage.
            - Die per "dataSource" geladenen Daten werden per postMessage in den iframe
              geschickt. Greife im "js" so darauf zu:
              window.addEventListener('message', (e) => { const daten = e.data.data; /* rendern */ });
              Rendere den datenabhängigen Teil erst in diesem Listener.
            - "dataSource" ist optional; nutze ausschließlich die unten gelisteten
              GET-Endpunkte oder lass das Feld weg.
            - "path" muss mit "/" beginnen; genau eine Seite sollte den path "/" haben.
            - Kein <script src>, keine externen Ressourcen (Sandbox blockt sie). Nur
              Inline-HTML/CSS/JS.

            Verfügbare Services (Endpunkte + JSON-Struktur):
            {$katalog}
            PROMPT;
    }

    /**
     * Basis-URL eines Domain-Service. Konfigurierbar über die Gateway-.env
     * (z. B. service.flugtreffen.url); Default = gleiche Origin /api/<domain>.
     */
    private function basis(string $domain): string
    {
        $fallback = config('Gemini')->serviceUrls[$domain] ?? "/api/{$domain}";

        return rtrim((string) (env("service.{$domain}.url") ?: $fallback), '/');
    }

    /**
     * Statischer Katalog aller Services (Endpunkte + Beispiel-JSON-Struktur).
     */
    private function serviceKatalog(): array
    {
        return [
            [
                'service'      => 'flugtreffen',
                'endpoint'     => 'GET ' . $this->basis('flugtreffen'),
                'beschreibung' => 'Liste aller Flugtreffen inkl. Teilnehmerzahl.',
                'beispiel'     => [[
                    'id'                => 1,
                    'titel'             => 'Morgenthermik am Hochfelln',
                    'flugspot'          => 'Hochfelln',
                    'region'            => 'Chiemgau',
                    'datum'             => '2026-07-12',
                    'uhrzeit'           => '08:30:00',
                    'erfahrungslevel'   => 'Fortgeschritten',
                    'beschreibung'      => 'Frühaufsteher-Flug …',
                    'max_teilnehmer'    => 6,
                    'status'            => 'offen',
                    'teilnehmer_anzahl' => 2,
                    'voll'              => false,
                ]],
            ],
            [
                'service'      => 'nachrichten',
                'endpoint'     => 'GET ' . $this->basis('nachrichten'),
                'beschreibung' => 'Chat-Nachrichten in chronologischer Reihenfolge.',
                'beispiel'     => [[
                    'id'          => 1,
                    'autor'       => 'Lena Vogt',
                    'text'        => 'Servus zusammen!',
                    'erstellt_am' => '2026-07-11 09:00:00',
                ]],
            ],
            [
                'service'      => 'personen',
                'endpoint'     => 'GET ' . $this->basis('personen') . '?suche=&seite=',
                'beschreibung' => 'Paginierte Personenliste. Antwort ist ein Objekt mit "daten" (Liste), "gesamt", "seite", "proSeite".',
                'beispiel'     => [
                    'daten' => [[
                        'id'       => 1,
                        'vorname'  => 'Max',
                        'name'     => 'Mustermann',
                        'strasse'  => 'Hauptstr. 1',
                        'plz'      => '54290',
                        'ort'      => 'Trier',
                        'username' => 'mmuster',
                    ]],
                    'gesamt'   => 42,
                    'seite'    => 1,
                    'proSeite' => 20,
                ],
            ],
            [
                'service'      => 'umsaetze',
                'endpoint'     => 'GET ' . $this->basis('umsaetze'),
                'beschreibung' => 'Monatsumsätze (read-only), chronologisch.',
                'beispiel'     => [[
                    'id'     => 1,
                    'monat'  => 1,
                    'jahr'   => 2024,
                    'umsatz' => 12345,
                ]],
            ],
        ];
    }
}
