<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\Token;
use App\Models\NachrichtModel;
use CodeIgniter\API\ResponseTrait;

/**
 * REST-API für den Gruppenchat (FlightMeet, Übungsblatt 3, Aufgabe 9).
 */
class Nachrichten extends BaseController
{
    use ResponseTrait;

    /**
     * GET /api/nachrichten — alle Chat-Nachrichten.
     */
    public function index()
    {
        $nachrichten = array_map(static function ($n) {
            $n['id'] = (int) $n['id'];

            return $n;
        }, (new NachrichtModel())->alle());

        return $this->respond($nachrichten);
    }

    /**
     * POST /api/nachrichten — Nachricht senden.
     */
    public function create()
    {
        // Schreiben nur mit gültigem Token (Admin oder Gast). Der Autor kommt
        // aus dem Token, nicht aus dem Body – so kann niemand einen fremden
        // Namen unterschieben.
        $auth = Token::ausRequest($this->request);
        if ($auth === null) {
            return $this->failUnauthorized('Bitte einloggen, um im Chat zu schreiben.');
        }

        $model = new NachrichtModel();
        $body  = $this->request->getJSON(true) ?? [];

        $daten = [
            'autor' => (string) ($auth['name'] ?? 'Gast'),
            'text'  => trim((string) ($body['text'] ?? '')),
        ];

        if (! $model->insert($daten)) {
            return $this->failValidationErrors($model->errors());
        }

        $neu       = $model->find($model->getInsertID());
        $neu['id'] = (int) $neu['id'];

        return $this->respondCreated($neu);
    }
}
