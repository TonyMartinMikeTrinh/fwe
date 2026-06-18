<?php

namespace App\Controllers;

use App\Models\AntwortModel;

class Leaderboard extends BaseController
{
    public function index()
    {
        $antwortModel = new AntwortModel();
        return view('leaderboard', [
            'eintraege' => $antwortModel->leaderboard(),
        ]);
    }
}
