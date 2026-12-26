<!DOCTYPE html>
<html>
<head>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <title>Football League Management</title>
</head>
<body>

    <div class="container mt-4">

        <div class="page-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('teams.index') }}">Teams</a>
            <a href="{{ route('players.index') }}">Players</a>
            <a href="{{ route('fixtures.index') }}">Fixtures</a>
        </div>

        @yield('content')

    </div>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>