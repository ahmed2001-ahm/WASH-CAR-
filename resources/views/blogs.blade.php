<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conseils & Blogs — WashCar</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    {{-- ── HEADER ──────────────────────────────────── --}}
    <header>
        <nav>
            <div class="container header-container">
                <a href="{{ route('home') }}" class="logo">
                    <i class="fas fa-car"></i>
                    Wash<span>Car</span>
                </a>
                <ul class="nav-links">
                    <li><a href="{{ route('home') }}">← Retour</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>

        {{-- Hero --}}
        <section class="hero">
            <div class="hero-content">
                <h1>Conseils & Blogs de Lavage Auto</h1>
                <p>Restez informé avec nos derniers articles et astuces pour entretenir votre voiture.</p>
            </div>
        </section>

        {{-- Blog cards --}}
        <div class="blogs-container">

            <div class="blog">
                <img src="{{ asset('locale.jpg') }}" alt="Blog 1">
                <h3>5 Astuces pour un Lavage Auto Écologique</h3>
                <p>Découvrez comment laver votre voiture tout en respectant l'environnement avec ces astuces simples et efficaces.</p>
            </div>

            <div class="blog">
                <img src="{{ asset('mobile.jpg') }}" alt="Blog 2">
                <h3>Les Meilleurs Produits pour le Nettoyage Intérieur</h3>
                <p>Un guide complet des produits indispensables pour garder l'intérieur de votre voiture propre et frais.</p>
            </div>

            <div class="blog">
                <img src="{{ asset('lav.jpg') }}" alt="Blog 3">
                <h3>Comment Protéger la Peinture de Votre Voiture</h3>
                <p>Apprenez les techniques essentielles pour protéger la peinture de votre voiture contre les agressions extérieures.</p>
            </div>

        </div>

    </main>

</body>
</html>