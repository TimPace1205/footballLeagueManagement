<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fixture;

class FixtureController extends Controller
{
    public function listFixtures(){
        $fixtures = Fixture::all();
        return view('fixtures.index',compact('fixtures'));
    }
}
