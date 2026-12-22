<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    public function listTeams(Request $request){

        if($request->sort == 'desc'){
            $sort = 'desc';
        }else{
            $sort = 'asc';
        }
        $teams = Team::orderBy('name', $sort)->get();

        return view('teams', compact('teams'));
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

    public function editTeam($id){
        $team = Team::findOrFail($id);

        return view('editTeam', compact('team'));
    }

    public function updateTeam($id, Request $request){

        $request->validate([
            'name' => 'required',
            'coach_name' => 'required',
        ]);

        $team = Team::findOrFail($id);
        $team->update($request->all());

        return redirect()->route('teams.index')
            ->with('message', 'Team updated.');
    }

    public function deleteTeam($id){

        $team = Team::findOrFail($id);
        $team->delete();

        return redirect()->route('teams.index')
            ->with('message', 'Team deleted');
    }
}
