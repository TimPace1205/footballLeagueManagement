@extends('main')

@section('content')

    <h1>Football League Management System</h1>

    <h2>League Table</h2>

    <table class="table table-striped table-hover">
        <tr>
            <th>Position</th>
            <th>Team</th>
            <th>Played</th>
            <th>Won</th>
            <th>Drawn</th>
            <th>Lost</th>
            <th>GF</th>
            <th>GA</th>
            <th>GD</th>
            <th>Points</th>
        </tr>

        @foreach($teams as $team)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $team->name }}</td>
                <td>{{ $team->played }}</td>
                <td>{{ $team->wins }}</td>
                <td>{{ $team->draws }}</td>
                <td>{{ $team->losses }}</td>
                <td>{{ $team->goals_for }}</td>
                <td>{{ $team->goals_against }}</td>
                <td>{{ $team->goal_difference }}</td>
                <td>{{ $team->points }}</td>
            </tr>
        @endforeach

    </table>

@endsection