
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Gestion</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <div class="logo">Gestion Appro</div>

    <nav>
        <a href="{{ route('home') }}">Accueil</a>
        <a href="{{ route('fournisseurs.index') }}">Fournisseurs</a>
        <a href="{{ route('approvisionnements.index') }}">Approvisionnements</a>
    </nav>
</header>

<main class="container">

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

<footer>
    <p>© 2026 - Gestion des Fournisseurs et Approvisionnements</p>
</footer>

</body>
</html>
