<?php

namespace App\Controllers;

class TicTacToe extends BaseController
{
    public function index(): string
    {
        return view('tictactoe');
    }
}
