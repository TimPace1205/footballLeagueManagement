@extends('main')

@section('content')

    <h1>Edit Player</h1>

    <form action="{{ route('players.update', $player->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Team:</label>
        <select name="team_id">
            <option value="">Select Team</option>

            @foreach($teams as $team)
                <option value="{{ $team->id }}"
                    {{ $team->id == old('team_id', $player->team_id) ? 'selected' : '' }}>
                    {{ $team->name }}
                </option>
            @endforeach
        </select>

        @error('team_id')
            <p>{{ $message }}</p>
        @enderror

        <label>First Name:</label>
        <input type="text" name="first_name" value="{{ old('first_name', $player->first_name) }}">

        @error('first_name')
            <p>{{ $message }}</p>
        @enderror

        <label>Last Name:</label>
        <input type="text" name="last_name" value="{{ old('last_name', $player->last_name) }}">

        @error('last_name')
            <p>{{ $message }}</p>
        @enderror

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $player->date_of_birth) }}">

        @error('date_of_birth')
            <p>{{ $message }}</p>
        @enderror

        <label>Position:</label>
        <input type="text" name="position" value="{{ old('position', $player->position) }}">

        @error('position')
            <p>{{ $message }}</p>
        @enderror

        <label>Shirt Number:</label>
        <input type="number" name="shirt_number" value="{{ old('shirt_number', $player->shirt_number) }}">

        @error('shirt_number')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Update Player</button>

        <a href="{{ route('players.index') }}">Cancel</a>
    </form>

@endsection