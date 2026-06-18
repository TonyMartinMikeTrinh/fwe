<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AntwortModel;

class Antworten extends BaseController
{
    public function index()
    {
        return view('admin/antworten', [
            'antworten' => (new AntwortModel())->alleMitDetails(),
        ]);
    }
}
