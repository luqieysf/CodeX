<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GameController extends Controller
{
    public function memory()
    {
        return view('games.memory');
    }

    public function skribbl()
    {
        return view('games.skribbl');
    }

    public function codenames()
    {
        return view('games.codenames');
    }
}