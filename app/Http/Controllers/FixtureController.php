<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fixture;
use App\Models\Team;

class FixtureController extends Controller
{
    public function listFixtures(Request $request){
        $teams = Team::all();
        if($request->sort == 'desc'){
            $sort = 'desc';
        }else{
            $sort = 'asc';
        }

        if($request->team_id != ''){
            $fixtures = Fixture::where('home_team_id', $request->team_id)
                ->orWhere('away_team_id', $request->team_id)
                ->orderBy('match_date', $sort)->get();
        }else{
            $fixtures = Fixture::orderBy('match_date', $sort)->get();
        }
        return view('fixtures', compact('fixtures', 'teams'));
    }
    public function addFixture(Request $request){

    $request->validate([
        'home_team_id' => 'required|exists:teams,id',
        'away_team_id' => 'required|exists:teams,id|different:home_team_id',
        'match_date' => 'required|date',
        'venue' => 'required',
        'home_goals' => 'nullable|required_with:away_goals|integer|min:0',
        'away_goals' => 'nullable|required_with:home_goals|integer|min:0',
    ]);

    Fixture::create($request->all());

    return redirect()->route('fixtures.index')->with('message', 'Fixture added');
}
    public function editFixture($id){
        $fixture = Fixture::findOrFail($id);
        $teams = Team::all();

        return view('editFixture', compact('fixture', 'teams'));
    }

    public function updateFixture($id, Request $request){

        $request->validate([
            'home_team_id' => 'required|exists:teams,id',
            'away_team_id' => 'required|exists:teams,id|different:home_team_id',
            'match_date' => 'required|date',
            'venue' => 'required',
            'home_goals' => 'nullable|required_with:away_goals|integer|min:0',
            'away_goals' => 'nullable|required_with:home_goals|integer|min:0',
        ]);

        $fixture = Fixture::findOrFail($id);
        $fixture->update($request->all());

        return redirect()->route('fixtures.index')
            ->with('message', 'Fixture updated');
    }

    public function deleteFixture($id){
        $fixture = Fixture::findOrFail($id);
        $fixture->delete();

        return redirect()->route('fixtures.index')
            ->with('message', 'Fixture deleted');
    }
}
