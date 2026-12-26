@extends('main')

@section('content')

    <h1>Edit Fixture</h1>

    <form action="{{ route('fixtures.update', $fixture->id) }}" method="POST" class="mb-4">
        @csrf
        @method('PUT')

        <label>Home Team:</label>
        <select name="home_team_id" class="form-control mb-2">
            <option value="">Select Home Team</option>

            @foreach($teams as $team)
                <option value="{{ $team->id }}"
                    {{ $team->id == old('home_team_id', $fixture->home_team_id) ? 'selected' : '' }}>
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
                    {{ $team->id == old('away_team_id', $fixture->away_team_id) ? 'selected' : '' }}>
                    {{ $team->name }}
                </option>
            @endforeach
        </select>

        @error('away_team_id')
            <p>{{ $message }}</p>
        @enderror

        <label>Match Date:</label>
        <input type="datetime-local" name="match_date" class="form-control mb-2" value="{{ old('match_date', $fixture->match_date) }}">

        @error('match_date')
            <p>{{ $message }}</p>
        @enderror

        <label>Venue:</label>
        <input type="text" name="venue" class="form-control mb-2" value="{{ old('venue', $fixture->venue) }}">

        @error('venue')
            <p>{{ $message }}</p>
        @enderror

        <label>Home Goals:</label>
        <input type="number" name="home_goals" class="form-control mb-2" value="{{ old('home_goals', $fixture->home_goals) }}">

        @error('home_goals')
            <p>{{ $message }}</p>
        @enderror

        <label>Away Goals:</label>
        <input type="number" name="away_goals" class="form-control mb-2" value="{{ old('away_goals', $fixture->away_goals) }}">

        @error('away_goals')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-outline-dark">Update Fixture</button>

        <a href="{{ route('fixtures.index') }}" class="btn btn-outline-dark">Cancel</a>
    </form>

@endsection