<?php

namespace App\Controllers;

use App\Models\TeilnehmerModel;

class Auth extends BaseController
{
    /* ─── Registrierung ─────────────────────────────────────── */

    public function registrieren()
    {
        return view('auth/registrieren');
    }

    public function doRegistrieren()
    {
        $rules = [
            'benutzername' => 'required|min_length[3]|max_length[50]|is_unique[teilnehmer.benutzername]',
            'email'        => 'required|valid_email|max_length[100]|is_unique[teilnehmer.email]',
            'passwort'     => 'required|min_length[6]',
            'passwort2'    => 'required|matches[passwort]',
            'gruppenname'  => 'permit_empty|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new TeilnehmerModel();
        $model->insert([
            'benutzername'  => $this->request->getPost('benutzername'),
            'email'         => $this->request->getPost('email'),
            'passwort_hash' => password_hash($this->request->getPost('passwort'), PASSWORD_DEFAULT),
            'gruppenname'   => $this->request->getPost('gruppenname'),
        ]);

        return redirect()->to(site_url('login'))->with('success', 'Registrierung erfolgreich. Bitte einloggen.');
    }

    /* ─── Login / Logout ────────────────────────────────────── */

    public function login()
    {
        return view('auth/login');
    }

    public function doLogin()
    {
        $rules = [
            'benutzername' => 'required',
            'passwort'     => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new TeilnehmerModel();
        $user  = $model->findeByBenutzername($this->request->getPost('benutzername'));

        if (! $user || ! password_verify($this->request->getPost('passwort'), $user['passwort_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Falscher Benutzername oder falsches Passwort.');
        }

        session()->set([
            'teilnehmer_id'   => $user['id'],
            'benutzername'    => $user['benutzername'],
            'gruppenname'     => $user['gruppenname'],
        ]);

        return redirect()->to(site_url('stationen'))->with('success', 'Willkommen, ' . esc($user['benutzername']) . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('/'))->with('success', 'Erfolgreich abgemeldet.');
    }
}
