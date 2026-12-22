<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion Loyer | Accueil</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/compact-ui.css') }}">
    
    <style>
        body {
            background: linear-gradient(135deg, #0b1c3c 0%, #173868 50%, #1e4b87 100%);
            min-height: 100vh;
            color: #fff;
            display: flex;
            flex-direction: column;
        }

        .catalogue-section {
            background: linear-gradient(135deg, #0b1c3c 0%, #173868 50%, #1e4b87 100%);
        }

        /* Section Héro Plein Écran avec diaporama d'arrière-plan */
        .hero-section {
            position: relative;
            min-height: 68vh;
            display: flex;
            align-items: center;
            color: #fff;
            padding-top: 88px;
            overflow: hidden;
        }

        /* Conteneur des slides d'arrière-plan */
        .hero-bg-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .hero-bg-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            animation: bgSlideAnimation 18s infinite ease-in-out;
        }

        /* 3 Images différentes avec un décalage d'animation */
        .hero-bg-slide:nth-child(1) {
            background-image: linear-gradient(rgba(11, 28, 60, 0.75), rgba(23, 56, 104, 0.75)), url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1920&q=80');
            animation-delay: 0s;
        }

        .hero-bg-slide:nth-child(2) {
            background-image: linear-gradient(rgba(11, 28, 60, 0.75), rgba(23, 56, 104, 0.75)), url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1920&q=80');
            animation-delay: 6s;
        }

        .hero-bg-slide:nth-child(3) {
            background-image: linear-gradient(rgba(11, 28, 60, 0.75), rgba(23, 56, 104, 0.75)), url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1920&q=80');
            animation-delay: 12s;
        }

        @keyframes bgSlideAnimation {
            0% { opacity: 0; transform: scale(1); }
            8% { opacity: 1; }
            33% { opacity: 1; }
            41% { opacity: 0; transform: scale(1.05); }
            100% { opacity: 0; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .navbar {
            background-color: transparent !important;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 10;
        }

        /* Style professionnel pour les cartes de maisons */
        .house-card {
            background: linear-gradient(145deg, #10264a 0%, #173868 100%);
            color: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.24);
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .house-card:hover {
            border-color: rgba(255, 255, 255, 0.24);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.32);
        }
        .house-card .border-top {
            border-color: rgba(255, 255, 255, 0.2) !important;
        }
        .house-img-container {
            height: 180px;
            overflow: hidden;
            background-color: #10264a;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .house-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .house-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            color: rgba(255, 255, 255, 0.7);
            background: linear-gradient(135deg, #10264a 0%, #173868 100%);
        }
        .empty-houses {
            color: #fff;
            background: rgba(11, 28, 60, 0.85);
            border-color: rgba(255, 255, 255, 0.15) !important;
        }
        .house-description {
            min-height: 3rem;
        }
    </style>
</head>
<body>

    <!-- Barre de navigation transparente -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span>GestionLoyer</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link text-white active px-3" href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i> Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3 rounded-pill" href="{{ route('services') }}"><i class="bi bi-gear me-1"></i> Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3 rounded-pill" href="{{ route('apropos') }}"><i class="bi bi-info-circle me-1"></i> À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3 rounded-pill" href="{{ route('contact') }}"><i class="bi bi-envelope me-1"></i> Contact</a>
                    </li>

                    @auth
                        <!-- Si l'utilisateur est connecté, on affiche un lien vers son tableau de bord -->
                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('dashboard') }}" class="btn btn-info rounded-pill px-4 fw-semibold text-dark shadow-sm">
                                <i class="bi bi-speedometer2 me-1"></i> Tableau de bord
                            </a>
                        </li>
                    @else
                        <!-- Si c'est un visiteur, on affiche Inscription et Connexion -->
                        @if (Route::has('register'))
                            <li class="nav-item ms-lg-3">
                                <a href="{{ route('register') }}" class="btn btn-outline-light rounded-pill px-4 fw-semibold shadow-sm">
                                    <i class="bi bi-person-plus me-1"></i> S'inscrire
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Section Héro avec diapositive en arrière-plan -->
    <header class="hero-section">
        <div class="hero-bg-slider">
            <div class="hero-bg-slide"></div>
            <div class="hero-bg-slide"></div>
            <div class="hero-bg-slide"></div>
        </div>

        <div class="container text-center py-4 hero-content">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-bold fs-6 shadow-sm">L’immobilier, en toute confiance</span>
                    </div>
                    <h1 class="display-4 fw-bold mb-3 text-white">Le bon logement peut changer votre quotidien.</h1>
                    <p class="lead text-white-50 mx-auto mb-0" style="max-width: 700px;">
                        À la recherche d’un endroit à appeler chez vous, ou prêt à louer et gérer vos biens plus simplement ? GestionLoyer rapproche locataires et gestionnaires, du premier contact au suivi des loyers.
                    </p>
                    <div class="mt-4">
                        <a href="{{ asset('downloads/gestion-loyer.apk') }}" class="btn btn-info rounded-pill px-4 fw-semibold shadow-sm" download="GestionLoyer.apk">
                            <i class="bi bi-download me-2"></i>Télécharger l’application Android
                        </a>
                        <p class="text-white-50 small mt-2 mb-0">Disponible pour les appareils Android</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Section Catalogue des Maisons Disponibles -->
    <main class="catalogue-section flex-grow-1">
        <div class="container my-4 py-3">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-white">Logements disponibles</h2>
                <p class="text-white-50 mx-auto" style="max-width: 680px;">Consultez les logements disponibles et comparez leur adresse, leur description et leur loyer mensuel.</p>
            </div>

            <div class="row g-3 justify-content-center">
                @forelse($houses as $house)
                    <div class="col-md-6 col-xl-4">
                        <article class="house-card h-100 d-flex flex-column">
                            <div class="house-img-container">
                                @if($house->image_url)
                                    <img src="{{ $house->image_url }}" alt="Photo de {{ $house->title }}" loading="lazy">
                                @else
                                    <div class="house-image-placeholder" role="img" aria-label="Photo non disponible pour {{ $house->title }}">
                                        <i class="bi bi-house fs-1"></i>
                                        <span>Photo non disponible</span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h3 class="h5 fw-bold text-white mb-0">{{ $house->title }}</h3>
                                    <span class="badge rounded-pill text-bg-success">Disponible</span>
                                </div>
                                <p class="text-white-50 small mb-2">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $house->address }}
                                </p>
                                <p class="house-description text-white-50 small mb-3">
                                    {{ Str::limit($house->description, 90) }}
                                </p>

                                <div class="mt-auto d-flex justify-content-between align-items-center gap-3 pt-3 border-top">
                                    <div class="text-nowrap">
                                        <span class="fw-bold text-success fs-5">{{ number_format($house->price, 2, ',', ' ') }} $</span>
                                        <small class="text-white-50 d-block">par mois</small>
                                    </div>

                                    @auth
                                        <form action="{{ route('houses.client.choisir', $house->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                                                Choisir ce bien
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">Se connecter</a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-houses p-3 shadow-sm rounded-4 d-inline-block border">
                            <i class="bi bi-house-slash fs-1 text-white-50 mb-2 d-block"></i>
                            <p class="text-white-50 mb-0">Aucune maison disponible pour le moment. Revenez un peu plus tard !</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="text-white text-center py-3 mt-auto border-top border-secondary opacity-75">
        <div class="container">
            <p class="mb-0 text-white-50 small">&copy; 2026 GestionLoyer Tous droits réservés.</p>
        </div>
    </footer>

    @include('components.rental-assistant')

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>