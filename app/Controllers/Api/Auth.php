<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\Token;
use CodeIgniter\API\ResponseTrait;

/**
 * Token-Login für die FlightMeet-App.
 *
 * POST /api/login  { username, password }
 *   - "Admin" + Passwort "admin" -> Rolle "admin"
 *   - jeder andere Name          -> Rolle "guest" (Passwort egal)
 * Antwort: { token, role, name }. Der Token wird für geschützte Aktionen als
 * "Authorization: Bearer <token>" mitgeschickt (z. B. Chat schreiben).
 */
class Auth extends BaseController
{
    use ResponseTrait;

    public function login()
    {
        $body = $this->request->getJSON(true) ?? [];
        $user = trim((string) ($body['username'] ?? ''));
        $pass = (string) ($body['password'] ?? '');

        if ($user === '') {
            return $this->failValidationErrors(['username' => 'Bitte einen Namen angeben.']);
        }

        // "admin" ist reserviert: nur mit korrektem Passwort, damit sich niemand
        // als Admin ausgeben kann. Alles andere ist ein Gast.
        if (strtolower($user) === 'admin') {
            if ($pass !== 'admin') {
                return $this->failUnauthorized('Falsches Admin-Passwort.');
            }
            $role = 'admin';
            $name = 'Admin';
        } else {
            $role = 'guest';
            $name = $user;
        }

        return $this->respond([
            'token' => Token::sign(['name' => $name, 'role' => $role]),
            'role'  => $role,
            'name'  => $name,
        ]);
    }
}
