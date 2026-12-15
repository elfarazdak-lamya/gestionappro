<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Gestion Approvisionnement</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #263445;
        }

        header {
            background: #172b4d;
            color: white;
            padding: 22px 8%;
        }

        header h2 {
            margin-bottom: 8px;
        }

        nav {
            background: white;
            padding: 18px 8%;
            display: flex;
            gap: 25px;
            border-bottom: 1px solid #ddd;
        }

        nav a {
            color: #172b4d;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #2878d0;
        }

        .container {
            width: 85%;
            max-width: 1150px;
            margin: 35px auto;
        }

        h1 {
            margin-bottom: 22px;
            color: #172b4d;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #00000010;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            margin: 3px;
        }

        .btn-primary {
            background: #2878d0;
            color: white;
        }

        .btn-edit {
            background: #e6a23c;
            color: white;
        }

        .btn-delete {
            background: #d9534f;
            color: white;
        }

        .btn-back {
            background: #68788b;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #172b4d;
            color: white;
        }

        tr:hover {
            background: #f5f8fc;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        label {
            font-weight: bold;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 14px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error {
            color: #c62828;
            margin-bottom: 12px;
        }

        .actions {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #68788b;
        }
    </style>
</head>

<body>

    <header>
        <h2>Gestion des fournisseurs et des approvisionnements</h2>
        <p>Application de gestion - Laravel</p>
    </header>

    <nav>
        <a href="{{ route('home') }}">Accueil</a>
        <a href="{{ route('fournisseurs.index') }}">Fournisseurs</a>
        <a href="{{ route('approvisionnements.index') }}">Approvisionnements</a>
    </nav>

    <main class="container">

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        Gestion des fournisseurs et des approvisionnements
    </footer>

</body>
</html>
