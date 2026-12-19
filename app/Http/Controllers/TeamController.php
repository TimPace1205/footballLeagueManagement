<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    public function listTeams(){
        $teams = Team::all();
        return view('teams',compact('teams'));
    }

    public function addTeam(Request $request){

    $request->validate([
        'name' => 'required',
        'coach_name' => 'required',
    ]);

        Team::create($request->all());

        return redirect()->route('teams.index')
            ->with('message','Team added.');
    }    
}
