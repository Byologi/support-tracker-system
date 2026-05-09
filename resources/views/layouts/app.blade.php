<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support Tracker</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #111;
        }

        /* NAVBAR */
        .nav {
            background: #111;
            padding: 12px 20px;
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav a {
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            background: #333;
            border-radius: 6px;
        }

        .nav a:hover {
            background: #555;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }

        .btn {
            padding: 8px 12px;
            background: #111;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
        }

        .card {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<!-- GLOBAL NAVIGATION -->
<div class="nav">
    <a href="/dashboard">Dashboard</a>
    <a href="/activities">Activities</a>
    <a href="/activities/create">Create</a>
    <a href="/reports">Reports</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn">Logout</button>
    </form>
</div>

<!-- PAGE CONTENT -->
<div class="container">
    @yield('content')
</div>

</body>
</html>