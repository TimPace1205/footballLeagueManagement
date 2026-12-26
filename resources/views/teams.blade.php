@extends('main')

@section('content')

    <h1>Teams</h1>

    <h2>Add Team</h2>

    <form action="{{ route('teams.add') }}" method="POST" class="mb-4">
        @csrf

        <label>Team Name:</label>
        <input type="text" name="name" class="form-control mb-2" value="{{ old('name') }}">

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label>Coach Name:</label>
        <input type="text" name="coach_name" class="form-control mb-2" value="{{ old('coach_name') }}">

        @error('coach_name')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-outline-dark">Add Team</button>
    </form>

    @if ($message = session('message'))
        <p>{{ $message }}</p>
    @endif

    <form action="{{ route('teams.index') }}" method="GET" class="form-inline mb-3">

        <label class="mr-2">Sort by Team Name:</label>
        <select name="sort" class="form-control mr-2">
            <option value="asc">A-Z</option>
            <option value="desc"
                {{ request('sort') == 'desc' ? 'selected' : '' }}>Z-A</option>
        </select>

        <button type="submit" class="btn btn-outline-dark mr-2">Apply</button>

        <a href="{{ route('teams.index') }}" class="btn btn-outline-dark">Reset</a>

    </form>

    <table class="table table-striped table-hover">

        <thead>
            <tr>
                <th>Team Name</th>
                <th>Coach Name</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($teams as $team)
                <tr>
                    <td>{{ $team->name }}</td>
                    <td>{{ $team->coach_name }}</td>
                    <td>
                        <a href="{{ route('teams.edit', $team->id) }}"
                            class="btn btn-outline-dark btn-sm">Edit</a>

                        <a href="{{ route('teams.delete', $team->id) }}"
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