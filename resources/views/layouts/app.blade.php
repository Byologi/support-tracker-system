<!DOCTYPE html>
<html>
<head>
    <title>Support Tracker</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .btn {
            padding: 8px 12px;
            background: black;
            color: white;
            border: none;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
        }
    </style>
</head>
<body>

<div class="container">

    @yield('content')

</div>

</body>
</html>