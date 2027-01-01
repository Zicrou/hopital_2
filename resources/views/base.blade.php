<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#13343a">
    <title>@yield('title', 'Hôpital') — Hôpital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <div class="shell">
        <aside class="side">
            <a class="brand" href="{{ route('accueil') }}">
                Hôpital
                <span>Gestion des données de santé</span>
            </a>

            <div class="nav-label">Référentiels</div>
            <nav class="nav" aria-label="Navigation principale">
                <a class="{{ request()->routeIs('type-etablissements.*') ? 'active' : '' }}" href="{{ route('type-etablissements.index') }}">Types d’établissements</a>
                <a class="{{ request()->routeIs('oui-non.*') ? 'active' : '' }}" href="{{ route('oui-non.index') }}">Réponses oui / non</a>
            </nav>

            <div class="nav-label">Suivi médical</div>
            <nav class="nav">
                <a class="{{ request()->routeIs('cpn.*') ? 'active' : '' }}" href="{{ route('cpn.index') }}">Consultations pré-natales</a>
            </nav>

            <div class="side-bottom">Interface de suivi hospitalier</div>
        </aside>

        <div class="main">
            <header class="topbar">
                <span class="crumb">@yield('title', 'Tableau de bord')</span>
                <div class="user"><span class="avatar">H</span><span>Hôpital</span></div>
            </header>

            <main class="content">
                @if(session('success'))
                    <div class="alert">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert error-box">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(request()->routeIs('accueil'))
                    <div class="heading">
                        <div>
                            <div class="eyebrow">Espace de travail</div>
                            <h1>Gestion hospitalière</h1>
                            <p class="sub">Accédez rapidement aux référentiels et au suivi des consultations.</p>
                        </div>
                    </div>
                    <div class="selection-grid">
                        <a class="selection-card" href="{{ route('type-etablissements.index') }}">
                            <span class="selection-card__title">Types d’établissements</span>
                            <span class="selection-card__meta">Gérer les catégories d’établissements.</span>
                            <span class="selection-card__action">Ouvrir <span aria-hidden="true">→</span></span>
                        </a>
                        <a class="selection-card" href="{{ route('oui-non.index') }}">
                            <span class="selection-card__title">Réponses oui / non</span>
                            <span class="selection-card__meta">Gérer les libellés utilisés dans les formulaires.</span>
                            <span class="selection-card__action">Ouvrir <span aria-hidden="true">→</span></span>
                        </a>
                        <a class="selection-card" href="{{ route('cpn.index') }}">
                            <span class="selection-card__title">Consultations pré-natales</span>
                            <span class="selection-card__meta">Consulter et enregistrer les suivis prénataux.</span>
                            <span class="selection-card__action">Ouvrir <span aria-hidden="true">→</span></span>
                        </a>
                    </div>
                @else
                    @yield('content')
                @endif

                <p class="footer-note">Hôpital · Données de santé organisées avec soin.</p>
            </main>
        </div>
    </div>
</body>
</html>
