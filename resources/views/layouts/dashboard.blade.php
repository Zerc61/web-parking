<!DOCTYPE html>
<html>
<head>
    <title>Parking App</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

<div class="dashboard">

    <div class="sidebar">
        <h2>Parking</h2>

        @if(auth()->user()->role == 'admin')
        @include('layouts.sidebar.admin')
    @elseif(auth()->user()->role == 'petugas')
        @include('layouts.sidebar.petugas')
    @elseif(auth()->user()->role == 'owner')
        @include('layouts.sidebar.owner')
    @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button style="width:100%;margin-top:20px;">Logout</button>
        </form>
    </div>

    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>