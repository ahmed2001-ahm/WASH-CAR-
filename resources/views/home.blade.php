
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WASH CAR</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body>
    <header>
        <nav>
             <div class="container header-container">
            <a href="#" class="logo">
                <i class="fas fa-car"></i>
                Wash<span>Car</span>
            </a>
            <ul class="nav-links">
                <li><a href="#/">Accueil</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#professionals">Professionnels</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
            </ul>
           
        </nav>
    </header>


    <main>
        <section id="home" class="hero">
            <div class="hero-content">
                <h1>Trouvez le meilleur service Lavage près de chez vous</h1>
                <p>snas eau, sans rincage, a la main... Réservez en ligne facilement.</p>
<div class="searchBox">
            <input class="searchInput" type="text" name="" placeholder="Rechercher un service (ex: lavage auto sale)">
            <button class="searchButton" href="#">
<svg xmlns="http://www.w3.org/2000/svg" width="29" height="29" viewBox="0 0 29 29" fill="none">
  <g clip-path="url(#clip0_2_17)">
    <g filter="url(#filter0_d_2_17)">
      <path d="M23.7953 23.9182L19.0585 19.1814M19.0585 19.1814C19.8188 18.4211 20.4219 17.5185 20.8333 16.5251C21.2448 15.5318 21.4566 14.4671 21.4566 13.3919C21.4566 12.3167 21.2448 11.252 20.8333 10.2587C20.4219 9.2653 19.8188 8.36271 19.0585 7.60242C18.2982 6.84214 17.3956 6.23905 16.4022 5.82759C15.4089 5.41612 14.3442 5.20435 13.269 5.20435C12.1938 5.20435 11.1291 5.41612 10.1358 5.82759C9.1424 6.23905 8.23981 6.84214 7.47953 7.60242C5.94407 9.13789 5.08145 11.2204 5.08145 13.3919C5.08145 15.5634 5.94407 17.6459 7.47953 19.1814C9.01499 20.7168 11.0975 21.5794 13.269 21.5794C15.4405 21.5794 17.523 20.7168 19.0585 19.1814Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" shape-rendering="crispEdges"></path>
    </g>
  </g>
  <defs>
    <filter id="filter0_d_2_17" x="-0.418549" y="3.70435" width="29.7139" height="29.7139" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
      <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
      <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
      <feOffset dy="4"></feOffset>
      <feGaussianBlur stdDeviation="2"></feGaussianBlur>
      <feComposite in2="hardAlpha" operator="out"></feComposite>
      <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"></feColorMatrix>
      <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2_17"></feBlend>
      <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2_17" result="shape"></feBlend>
    </filter>
    <clipPath id="clip0_2_17">
      <rect width="28.0702" height="28.0702" fill="white" transform="translate(0.403503 0.526367)"></rect>
    </clipPath>
  </defs>
</svg>
            </button>
        </div>
                <div class="location-info">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Détection automatique de votre position</span>
                </div>
            </div>
        </section>

        <section id="services" class="services">
            <h2>Nos Catégories de Services</h2>
            <div class="services-grid">
                <div class="service-card mobile-service">
                    <h3>LAVAGE MOBILE</h3>
                    <p>Lavage écologique à domicile ou au bureau</p>
                    <a href="{{ url('lavage-mobile') }}" ><button class="btn-explorer">Explorer</button></a>
                </div>
                <div class="service-card local-service">
                    <h3>LAVAGE LOCAL</h3>
                    <p>Lavage professionnel en centre spécialisé</p>
                    <a href="{{ url('lavage-local') }}" ><button class="btn-secondary">Explorer</button></a>
                </div>
            </div>
        </section>
        <section id="professionals" class="professionals">
            <h2>Professionnels Recommandés</h2>
            <div class="professionals-list">
                <!-- Dynamic content will be loaded here -->
                
   @foreach($recommended as $lavage)

<div>
    <h3>{{ $lavage->name }}</h3>
    <img src="{{ asset('storage/'.$lavage->photo) }}" width="150">
    @if (Auth::check()&& Auth::id() !=$lavage->user_id)
    <button class="btn-primary">Réserver</button>
        
    @endif
</div>

@endforeach
            </div>
        </section>
        <section id="blog" class="blog">
            <h2>Conseils lavage</h2>
            <div class="blog-posts">
                <article class="blog-post">
                    <img src="lavage locale.jpg" alt="Lavage Auto">
                    <h3>Les avantages du lavage mobile</h3>
                    <p>Découvrez pourquoi le lavage mobile est la solution idéale pour garder votre voiture propre.</p>
                    <a href="{{ url('blogs') }}" class="read-more"><button>Lire la suite</button></a>
                </article>
                <article class="blog-post"> 
                    <img src="mobile.jpg" alt="Lavage Écologique">
                    <h3>Comment choisir un service de lavage écologique</h3>
                    <p>Apprenez à identifier les services de lavage respectueux de l'environnement pour votre véhicule.</p>
                    <a href="#" class="read-more"><button>Lire la suite</button></a>
                </article>
                <!-- More posts -->
            </div>
        </section>
       

        <section id="contact" class="contact">
            <h2>Contactez-nous</h2>
            <form class="contact-form">
                <input type="text" placeholder="Nom" required>
                <input type="email" placeholder="Email" required>
                <input type="text" placeholder="Téléphone" required>
                <textarea placeholder="Message" required></textarea>
                <button type="submit" class="btn-primary">Envoyer</button>
            </form>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>AutoServices</h4>
                <p>Votre plateforme de confiance pour tous vos besoins lavage automobiles.</p>
            </div>
            <div class="footer-section">
                <h4>Liens Utiles</h4>
                <ul>
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">Conditions d'utilisation</a></li>
                    <li><a href="#">Politique de confidentialité</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <p><i class="fas fa-phone"></i> +212 6 23 45 67 89</p>
                <p><i class="fas fa-envelope"></i> carwash@gmail.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p> 2026 carwash. Tous droits réservés.</p>
        </div>
    </footer>
    <script src="scripts.js"></script>
</body>
</html>
