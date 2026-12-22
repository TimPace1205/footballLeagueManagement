<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;
use App\Models\Team;


class PlayerController extends Controller
{
    public function listPlayers(Request $request){

    $teams = Team::all();
    if($request->sort == 'desc'){
        $sort = 'desc';
    }else{
        $sort = 'asc';
    }

    if($request->team_id != ''){
        $players = Player::where('team_id', $request->team_id)
            ->orderBy('last_name', $sort)->get();
    }else{
        $players = Player::orderBy('last_name', $sort)->get();
    }

    return view('players', compact('players', 'teams'));
}

    public function addPlayer(Request $request){
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'first_name' => 'required',
            'last_name' => 'required',
            'date_of_birth' => 'required|date',
            'position' => 'required',
            'shirt_number' => 'required|integer|min:1|max:99',
        ]);

        Player::create($request->all());

        return redirect()->route('players.index')->with('message','Player added');

    }

    public function editPlayer($id){
        $player = Player::findOrFail($id);
        $teams = Team::all();

        return view('editPlayer', compact('player', 'teams'));
    }

    public function updatePlayer($id, Request $request){

        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'first_name' => 'required',
            'last_name' => 'required',
            'date_of_birth' => 'required|date',
            'position' => 'required',
            'shirt_number' => 'required|integer|min:1|max:99',
        ]);

        $player = Player::findOrFail($id);
        $player->update($request->all());

        return redirect()->route('players.index')
            ->with('message', 'Player updated');
    }

    public function deletePlayer($id){
        $player = Player::findOrFail($id);
        $player->delete();

        return redirect()->route('players.index')
            ->with('message', 'Player deleted');
    }
    
}
