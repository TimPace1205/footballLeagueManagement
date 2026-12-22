@extends('main')

@section('content')

    <h1>Teams</h1>
    
    <h2>Add Team</h2>

    <form action="{{ route('teams.add') }}" method="POST">
        @csrf

        <label>Team Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label>Coach Name:</label>
        <input type="text" name="coach_name" value="{{ old('coach_name') }}">

        @error('coach_name')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Add Team</button>
    </form>

    @if ($message = session('message'))
        <p>{{ $message }}</p>
    @endif

    <form action="{{ route('teams.index') }}" method="GET">

        <label>Sort by Team Name:</label>
        <select name="sort">
            <option value="asc">A-Z</option>
            <option value="desc"
                {{ request('sort') == 'desc' ? 'selected' : '' }}>Z-A</option>
        </select>

        <button type="submit">Apply</button>

        <a href="{{ route('teams.index') }}">Reset</a>

    </form>
        

    <table>
        <tr>
            <th>Team Name</th>
            <th>Coach Name</th>
            <th>Actions</th>
        </tr>

        @foreach($teams as $team)
            <tr>
                <td>{{$team->name}}</td>
                <td>{{$team->coach_name}}</td>
                <td><a href="{{ route('teams.edit', $team->id) }}">Edit</a>
                    <a href="{{ route('teams.delete', $team->id) }}" class="btn-delete">Delete</a>
                </td>
            </tr>
        @endforeach

    </table>
        <form   id="form-delete" method="POST" style="display: none">
                @csrf
                @method('DELETE')
        </form>

@endsection