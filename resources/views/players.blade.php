@extends('main')

@section('content')

    <h1>Players</h1>

    <table>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Team</th>
            <th>Date of Birth</th>
            <th>Position</th>
            <th>Shirt Number</th>
        </tr>

        @foreach($players as $player)
            <tr>
                <td>{{$player->first_name}}</td>
                <td>{{$player->last_name}}</td>
                <td>{{$player->team->name}}</td>
                <td>{{$player->date_of_birth }}</td>
                <td>{{$player->position }}</td>
                <td>{{$player->shirt_number }}</td>
            </tr>
        @endforeach

    </table>

@endsection