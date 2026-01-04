<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfume Intelligence</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CDN simple --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        h2 {
            margin-bottom: 20px;
        }
        table th {
            background: #212529;
            color: #fff;
            font-size: 13px;
            text-align: center;
        }
        table td {
            font-size: 13px;
            vertical-align: middle;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">
            🧠 Perfume Intelligence
        </span>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
