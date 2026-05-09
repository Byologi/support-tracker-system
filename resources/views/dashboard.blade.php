<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <h1>Dashboard Working ✔</h1>

    <p>Welcome {{ auth()->user()->name }}</p>

    <a href="/activities">Go to Activities</a>

</body>
</html>