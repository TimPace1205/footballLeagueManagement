@extends('main')

@section('content')

    <h1>Fixtures and Results</h1>
    <h2>Add Fixture</h2>

    <form action="{{ route('fixtures.add') }}" method="POST" class="mb-4">
        @csrf

        <label>Home Team:</label>
        <select name="home_team_id" class="form-control mb-2">
            <option value="">Select Home Team</option>

            @foreach($teams as $team)
                <option value="{{ $team->id }}"
                    {{ $team->id == old('home_team_id') ? 'selected' : '' }}>
                    {{ $team->name }}
                </option>
            @endforeach
        </select>

        @error('home_team_id')
            <p>{{ $message }}</p>
        @enderror

        <label>Away Team:</label>
        <select name="away_team_id" class="form-control mb-2">
            <option value="">Select Away Team</option>

            @foreach($teams as $team)
                <option value="{{ $team->id }}"
                    {{ $team->id == old('away_team_id') ? 'selected' : '' }}>
                    {{ $team->name }}
                </option>
            @endforeach
        </select>

        @error('away_team_id')
            <p>{{ $message }}</p>
        @enderror

        <label>Match Date:</label>
        <input type="datetime-local" name="match_date" class="form-control mb-2" value="{{ old('match_date') }}">

        @error('match_date')
            <p>{{ $message }}</p>
        @enderror

        <label>Venue:</label>
        <input type="text" name="venue" class="form-control mb-2" value="{{ old('venue') }}">

        @error('venue')
            <p>{{ $message }}</p>
        @enderror

        <label>Home Goals:</label>
        <input type="number" name="home_goals" class="form-control mb-2" value="{{ old('home_goals') }}">

        @error('home_goals')
            <p>{{ $message }}</p>
        @enderror

        <label>Away Goals:</label>
        <input type="number" name="away_goals" class="form-control mb-2" value="{{ old('away_goals') }}">

        @error('away_goals')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-outline-dark">Add Fixture</button>
    </form>

    @if ($message = session('message'))
        <p>{{ $message }}</p>
    @endif

    <h2>Filter and Sort Fixtures</h2>

    <form action="{{ route('fixtures.index') }}" method="GET" class="form-inline mb-3">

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

        <label class="mr-2">Sort by Date:</label>
        <select name="sort" class="form-control mr-2">
            <option value="asc">Oldest First</option>
            <option value="desc"
                {{ request('sort') == 'desc' ? 'selected' : '' }}>
                Newest First
            </option>
        </select>

        <button type="submit" class="btn btn-outline-dark mr-2">Apply</button>

        <a href="{{ route('fixtures.index') }}" class="btn btn-outline-dark">Reset</a>

    </form>

    <table class="table table-striped table-hover">

        <thead>
            <tr>
                <th>Home Team</th>
                <th>Away Team</th>
                <th>Match Date</th>
                <th>Venue</th>
                <th>Home Goals</th>
                <th>Away Goals</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($fixtures as $fixture)
                <tr>
                    <td>{{ $fixture->homeTeam->name }}</td>
                    <td>{{ $fixture->awayTeam->name }}</td>
                    <td>{{ $fixture->match_date }}</td>
                    <td>{{ $fixture->venue }}</td>
                    <td>{{ $fixture->home_goals }}</td>
                    <td>{{ $fixture->away_goals }}</td>
                    <td>
                        <a href="{{ route('fixtures.edit', $fixture->id) }}"
                            class="btn btn-outline-dark btn-sm">Edit</a>

                        <a href="{{ route('fixtures.delete', $fixture->id) }}"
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