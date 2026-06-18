<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('admin/login');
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

        $model = new AdminModel();
        $admin = $model->findeByBenutzername($this->request->getPost('benutzername'));

        if (! $admin || ! password_verify($this->request->getPost('passwort'), $admin['passwort_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Falsche Zugangsdaten.');
        }

        session()->set([
            'admin_id'           => $admin['id'],
            'admin_benutzername' => $admin['benutzername'],
        ]);

        return redirect()->to(site_url('admin/dashboard'))->with('success', 'Admin-Login erfolgreich.');
    }

    public function logout()
    {
        session()->remove(['admin_id', 'admin_benutzername']);
        return redirect()->to(site_url('admin/login'))->with('success', 'Abgemeldet.');
    }
}
