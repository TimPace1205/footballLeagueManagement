<!DOCTYPE html>
<html>
<head>
    <title>Football League Management</title>
</head>
<body>

    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('teams.index') }}">Teams</a>
        <a href="{{ route('players.index') }}">Players</a>
        <a href="{{ route('fixtures.index') }}">Fixtures</a>
    </nav>

    

    @yield('content')
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>