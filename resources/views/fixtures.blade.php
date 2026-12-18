@extends('main')

@section('content')

    <h1>Fixtures and Results</h1>

    <table>
        <tr>
            <th>Home Team</th>
            <th>Away Team</th>
            <th>Match Date</th>
            <th>Venue</th>
            <th>Home Goals</th>
            <th>Away Goals</th>
        </tr>

        @foreach($fixtures as $fixture)
            <tr>
                <td>{{$fixture->homeTeam->name}}</td>
                <td>{{$fixture->awayTeam->name}}</td>
                <td>{{$fixture->match_date}}</td>
                <td>{{$fixture->venue}}</td>
                <td>{{$fixture->home_goals}}</td>
                <td>{{$fixture->away_goals}}</td>
            </tr>
        @endforeach

    </table>

@endsection