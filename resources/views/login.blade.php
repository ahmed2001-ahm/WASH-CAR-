<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WashCar — Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    {{-- ── HEADER ─────────────────────────────────────── --}}
    <header id="header">
        <div class="container header-container">
            <a href="#" class="logo">
                <i class="fas fa-car"></i>
                Wash<span>Car</span>
            </a>
            <div class="header-actions">
                <button class="header-btn" id="loginBtn">
                    <i class="fas fa-user"></i>
                    Connexion
                </button>
            </div>
        </div>
    </header>

    {{-- ── HERO ────────────────────────────────────────── --}}
    <section class="hero" id="home">
        <div class="background-slideshow">
            <div class="background-slide active" style="background-image: url('{{ asset('slide1.jpg') }}')"></div>
            <div class="background-slide"        style="background-image: url('{{ asset('slide2.jpg') }}')"></div>
            <div class="background-slide"        style="background-image: url('{{ asset('slide3.jpg') }}')"></div>
            <div class="background-slide"        style="background-image: url('{{ asset('slide5.jpg') }}')"></div>
            <div class="background-slide"        style="background-image: url('{{ asset('slide6.jpg') }}')"></div>
        </div>
        <div class="hero-overlay"></div>

        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>

        <div class="container hero-content">
            <p class="hero-subtitle">Expérience Lavage & Soin Auto d'Exception</p>
            <h1 class="hero-title">Vivez l'Art du Detailing de Précision</h1>
            <p class="hero-description">
                Confiez-nous votre véhicule pour un lavage méticuleusement exécuté,
                réalisé avec des produits haut de gamme et un savoir-faire d'expert.
            </p>
            <div class="hero-buttons">
                <a href="#services" class="btn">Nos Services <i class="fas fa-arrow-right"></i></a>
                <a href="#" onclick="openAuthModal('login'); return false;" class="btn btn-outline">Réserver</a>
            </div>
        </div>
    </section>

    {{-- ── CONSEILS ─────────────────────────────────────── --}}
    <section class="conseils-section">
        <div class="container">
            <h2 class="title">Conseils & Astuces Auto</h2>
            <p class="subtitle">
                Découvrez nos conseils pour entretenir votre voiture et la garder toujours propre.
            </p>
            <div class="cards">
                <div class="card-blog">
                    <img src="{{ asset('blog1.jpg') }}" alt="Blog 1">
                    <div class="card-body">
                        <h3>Comment garder sa voiture propre ?</h3>
                        <p>Quelques astuces simples pour maintenir votre voiture toujours propre.</p>
                        <a href="#" class="btn">Lire plus</a>
                    </div>
                </div>
                <div class="card-blog">
                    <img src="{{ asset('blog2.jpg') }}" alt="Blog 2">
                    <div class="card-body">
                        <h3>À quelle fréquence laver votre voiture ?</h3>
                        <p>Découvrez combien de fois vous devez laver votre voiture.</p>
                        <a href="#" class="btn">Lire plus</a>
                    </div>
                </div>
                <div class="card-blog">
                    <img src="{{ asset('blog3.jpg') }}" alt="Blog 3">
                    <div class="card-body">
                        <h3>Lavage en hiver : conseils</h3>
                        <p>Protégez votre voiture pendant l'hiver avec ces conseils.</p>
                        <a href="#" class="btn">Lire plus</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── À PROPOS ─────────────────────────────────────── --}}
    <section class="about-section">
        <div class="container about-content">
            <div class="about-img">
                <img src="{{ asset('about.jpg') }}" alt="À propos de WashCar">
            </div>
            <div class="about-text">
                <h2>À propos</h2>
                <p>
                    Nous sommes spécialisés dans le lavage automobile à domicile,
                    offrant un service rapide, professionnel et respectueux de l'environnement.
                </p>
                <p>
                    Notre objectif est de faciliter votre quotidien en vous proposant
                    un service pratique et de haute qualité, où que vous soyez.
                </p>
                <ul class="about-points">
                    <li>✔ Service rapide</li>
                    <li>✔ Produits professionnels</li>
                    <li>✔ Satisfaction garantie</li>
                </ul>
                <a href="#" class="btn">En savoir plus</a>
            </div>
        </div>
    </section>

    {{-- ── AUTH MODAL ───────────────────────────────────── --}}
    <div class="modal" id="authModal">
        <div class="modal-content">

            <span class="close-modal" id="closeAuthModal">&times;</span>

            {{-- Tabs --}}
            <div class="auth-tabs">
                <button class="auth-tab active" onclick="switchTab('login')">Connexion</button>
                <button class="auth-tab"        onclick="switchTab('register')">Inscription</button>
            </div>

            {{-- Error bag (shown when redirected back with errors) --}}
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- ── LOGIN FORM ── --}}
            <form id="loginForm" method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-group">
                    <label for="loginEmail">Adresse Email</label>
                    <input type="email" id="loginEmail" name="email"
                           value="{{ old('email') }}" required
                           placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label for="loginPassword">Mot de passe</label>
                    <input type="password" id="loginPassword" name="password"
                           required placeholder="••••••••">
                </div>
                <button type="submit" class="submit-btn">Se connecter</button>
                <p class="auth-switch">
                    Pas encore de compte ?
                    <a href="#" onclick="switchTab('register'); return false;">S'inscrire</a>
                </p>
            </form>

            {{-- ── REGISTER FORM ── --}}
            <form id="registerForm" method="POST" action="{{ route('register.post') }}" style="display:none;">
                @csrf
                <div class="form-group">
                    <label for="registerName">Nom complet</label>
                    <input type="text" id="registerName" name="name"
                           value="{{ old('name') }}" required
                           placeholder="Votre nom">
                </div>
                <div class="form-group">
                    <label for="registerPhone">Téléphone</label>
                    <input type="text" id="registerPhone" name="phone"
                           value="{{ old('phone') }}"
                           placeholder="+212 6 XX XX XX XX">
                </div>
                <div class="form-group">
                    <label for="registerEmail">Adresse Email</label>
                    <input type="email" id="registerEmail" name="email"
                           value="{{ old('email') }}" required
                           placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label for="registerRole">Je suis :</label>
                    <select name="role" id="registerRole" required>
                        <option value="user"         {{ old('role') === 'user'         ? 'selected' : '' }}>Client</option>
                        <option value="proprietaire" {{ old('role') === 'proprietaire' ? 'selected' : '' }}>Propriétaire</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="registerPassword">Mot de passe</label>
                    <input type="password" id="registerPassword" name="password"
                           required placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label for="registerPasswordConfirm">Confirmer le mot de passe</label>
                    <input type="password" id="registerPasswordConfirm" name="password_confirmation"
                           required placeholder="••••••••">
                </div>
                <button type="submit" class="submit-btn">Créer un compte</button>
                <p class="auth-switch">
                    Déjà un compte ?
                    <a href="#" onclick="switchTab('login'); return false;">Se connecter</a>
                </p>
            </form>

        </div>
    </div>

    {{-- ── FOOTER ───────────────────────────────────────── --}}
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>WashCar</h3>
                    <p>Votre plateforme de confiance pour tous vos besoins de lavage automobile.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Liens rapides</h3>
                    <ul class="footer-links">
                        <li><a href="#home"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                        <li><a href="#services"><i class="fas fa-chevron-right"></i> Services</a></li>
                        <li><a href="#blog"><i class="fas fa-chevron-right"></i> Blog</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact</h3>
                    <ul class="footer-links">
                        <li><a href="tel:+212623456789"><i class="fas fa-phone"></i> +212 6 23 45 67 89</a></li>
                        <li><a href="mailto:info@washcar.ma"><i class="fas fa-envelope"></i> info@washcar.ma</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2026 WashCar. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        /* ── Open/close modal ──────────────────────────── */
        function openAuthModal(tab = 'login') {
            document.getElementById('authModal').style.display = 'flex';
            switchTab(tab);
        }

        document.getElementById('loginBtn').addEventListener('click', function () {
            openAuthModal('login');
        });

        document.getElementById('closeAuthModal').addEventListener('click', function () {
            document.getElementById('authModal').style.display = 'none';
        });

        window.addEventListener('click', function (e) {
            const modal = document.getElementById('authModal');
            if (e.target === modal) modal.style.display = 'none';
        });

        /* ── Switch login / register tab ──────────────── */
        function switchTab(tab) {
            const loginForm    = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            const tabs         = document.querySelectorAll('.auth-tab');

            if (tab === 'login') {
                loginForm.style.display    = 'block';
                registerForm.style.display = 'none';
                tabs[0].classList.add('active');
                tabs[1].classList.remove('active');
            } else {
                loginForm.style.display    = 'none';
                registerForm.style.display = 'block';
                tabs[0].classList.remove('active');
                tabs[1].classList.add('active');
            }
        }

        /* ── Background slideshow ─────────────────────── */
        const slides  = document.querySelectorAll('.background-slide');
        let   current = 0;

        function changeSlide() {
            slides[current].classList.remove('active');
            current = (current + 1) % slides.length;
            slides[current].classList.add('active');
        }

        setInterval(changeSlide, 3000);

        /* ── Auto-open modal if Laravel redirected back with errors ── */
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', function () {
                // If register errors exist, open register tab; otherwise login
                openAuthModal('{{ $errors->has("name") || $errors->has("role") ? "register" : "login" }}');
            });
        @endif
    </script>

</body>
</html>