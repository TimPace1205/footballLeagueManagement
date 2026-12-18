@extends('main')

@section('content')

    <h1>Teams</h1>

    <table>
        <tr>
            <th>Team Name</th>
            <th>Coach Name</th>
        </tr>

        @foreach($teams as $team)
            <tr>
                <td>{{$team->name}}</td>
                <td>{{$team->coach_name}}</td>
            </tr>
        @endforeach

    </table>

@endsection