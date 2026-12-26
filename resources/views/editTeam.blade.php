@extends('main')

@section('content')

    <h1>Edit Team</h1>

    <form action="{{ route('teams.update', $team->id) }}" method="POST" class="mb-4">
        @csrf
        @method('PUT')

        <label>Team Name:</label>
        <input type="text" name="name" class="form-control mb-2" value="{{ old('name', $team->name) }}">

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label>Coach Name:</label>
        <input type="text" name="coach_name" class="form-control mb-2" value="{{ old('coach_name', $team->coach_name) }}">

        @error('coach_name')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-outline-dark">Update Team</button>

        <a href="{{ route('teams.index') }}" class="btn btn-outline-dark">Cancel</a>
    </form>

@endsection