@extends('main')

@section('content')

    <h1>Players</h1>
    <h2>Add Player</h2>

    <form action="{{ route('players.add') }}" method="POST" class="mb-4">
        @csrf

        <label>Team:</label>
        <select name="team_id" class="form-control mb-2">
            <option value="">Select Team</option>

            @foreach($teams as $team)
                <option value="{{ $team->id }}"
                    {{ $team->id == old('team_id') ? 'selected' : '' }}>
                    {{ $team->name }}
                </option>
            @endforeach
        </select>

        @error('team_id')
            <p>{{ $message }}</p>
        @enderror

        <label>First Name:</label>
        <input type="text" name="first_name" class="form-control mb-2" value="{{ old('first_name') }}">

        @error('first_name')
            <p>{{ $message }}</p>
        @enderror

        <label>Last Name:</label>
        <input type="text" name="last_name" class="form-control mb-2" value="{{ old('last_name') }}">

        @error('last_name')
            <p>{{ $message }}</p>
        @enderror

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth" class="form-control mb-2" value="{{ old('date_of_birth') }}">

        @error('date_of_birth')
            <p>{{ $message }}</p>
        @enderror

        <label>Position:</label>
        <input type="text" name="position" class="form-control mb-2" value="{{ old('position') }}">

        @error('position')
            <p>{{ $message }}</p>
        @enderror

        <label>Shirt Number:</label>
        <input type="number" name="shirt_number" class="form-control mb-2" value="{{ old('shirt_number') }}">

        @error('shirt_number')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-outline-dark">Add Player</button>
    </form>

    @if ($message = session('message'))
        <p>{{ $message }}</p>
    @endif

    <h2>Filter and Sort Players</h2>

    <form action="{{ route('players.index') }}" method="GET" class="form-inline mb-3">

        <label class="mr-2">Team:</label>
        <select name="team_id" class="form-control mr-2">
            <option value="">All Teams</option>

            @foreach($teams as $team)
                <option value="{{ $team->id }}"
                    {{ $team->id == request('team_id') ? 'selected' : '' }}>
                    {{ $team->name }}
                </option>
            @endforeach
        </select>

        <label class="mr-2">Sort by Surname:</label>
        <select name="sort" class="form-control mr-2">
            <option value="asc">A-Z</option>
            <option value="desc"
                {{ request('sort') == 'desc' ? 'selected' : '' }}>Z-A</option>
        </select>

        <button type="submit" class="btn btn-outline-dark mr-2">Apply</button>

        <a href="{{ route('players.index') }}" class="btn btn-outline-dark">Reset</a>

    </form>

    <table class="table table-striped table-hover">

        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Team</th>
                <th>Date of Birth</th>
                <th>Position</th>
                <th>Shirt Number</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($players as $player)
                <tr>
                    <td>{{ $player->first_name }}</td>
                    <td>{{ $player->last_name }}</td>
                    <td>{{ $player->team->name }}</td>
                    <td>{{ $player->date_of_birth }}</td>
                    <td>{{ $player->position }}</td>
                    <td>{{ $player->shirt_number }}</td>
                    <td>
                        <a href="{{ route('players.edit', $player->id) }}"
                            class="btn btn-outline-dark btn-sm">Edit</a>

                        <a href="{{ route('players.delete', $player->id) }}"
                            class="btn-delete btn btn-outline-dark btn-sm">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

    <form id="form-delete" method="POST" style="display: none">
        @csrf
        @method('DELETE')
    </form>

@endsection