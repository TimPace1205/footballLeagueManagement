@extends('main')

@section('content')

    <h1>Edit Team</h1>

    <form action="{{ route('teams.update', $team->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Team Name:</label>
        <input type="text" name="name" value="{{ old('name', $team->name) }}">

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label>Coach Name:</label>
        <input type="text" name="coach_name" value="{{ old('coach_name', $team->coach_name) }}">

        @error('coach_name')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Update Team</button>

        <a href="{{ route('teams.index') }}">Cancel</a>
    </form>

@endsection