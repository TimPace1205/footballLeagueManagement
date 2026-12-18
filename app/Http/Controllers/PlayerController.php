<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;


class PlayerController extends Controller
{
    public function listPlayers(){
        $players = Player::all();
        return view('players.index',compact('players'));
    }
    
}
