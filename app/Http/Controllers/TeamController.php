<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Fixture;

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

    public function calculateTeamStats($team){

        $fixtures = Fixture::where('home_team_id', $team->id)
            ->orWhere('away_team_id', $team->id)->get();

        $team->played = 0;
        $team->wins = 0;
        $team->draws = 0;
        $team->losses = 0;
        $team->goals_for = 0;
        $team->goals_against = 0;

        foreach($fixtures as $fixture){

            if($fixture->home_goals !== null &&
            $fixture->away_goals !== null){

                $team->played++;

                if($fixture->home_team_id == $team->id){
                    $goalsFor = $fixture->home_goals;
                    $goalsAgainst = $fixture->away_goals;
                }else{
                    $goalsFor = $fixture->away_goals;
                    $goalsAgainst = $fixture->home_goals;
                }

                $team->goals_for += $goalsFor;
                $team->goals_against += $goalsAgainst;

                if($goalsFor > $goalsAgainst){
                    $team->wins++;
                }else if($goalsFor == $goalsAgainst){
                    $team->draws++;
                }else{
                    $team->losses++;
                }
            }
        }

        $team->goal_difference = $team->goals_for - $team->goals_against;
        $team->points = ($team->wins * 3) + $team->draws;
    }

    public function leagueTable(){
        $teams = Team::all();

        foreach($teams as $team){
            $this->calculateTeamStats($team);
        }

        $teams = $teams->sortBy([
            ['points', 'desc'],
            ['goal_difference', 'desc'],
            ['name', 'asc']
        ]);

        return view('welcome', compact('teams'));
    }
}
