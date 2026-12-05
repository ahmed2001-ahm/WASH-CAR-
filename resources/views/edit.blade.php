<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WashCar — Lavage Automobile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ============================================================
           DESIGN TOKENS
        ============================================================ */
        :root {
            --blue-900: #050d1a;
            --blue-800: #0a1628;
            --blue-700: #0d2045;
            --accent:   #00c2ff;
            --accent-2: #0077ff;
            --white:    #ffffff;
            --grey-100: #f0f4f8;
            --grey-300: #c8d6e5;
            --grey-500: #8fa3ba;
            --grey-700: #3d5166;
            --card-bg:  rgba(255,255,255,0.04);
            --card-border: rgba(0,194,255,0.15);
            --radius-sm: 10px;
            --radius-md: 18px;
            --radius-lg: 28px;
            --shadow-card: 0 8px 40px rgba(0,0,0,0.35);
            --shadow-glow: 0 0 40px rgba(0,194,255,0.25);
            --font-display: 'Syne', sans-serif;
            --font-body:    'DM Sans', sans-serif;
            --nav-h: 72px;
            --transition: 0.3s cubic-bezier(0.4,0,0.2,1);
        }

        /* ============================================================
           RESET & BASE
        ============================================================ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            background: var(--blue-900);
            color: var(--white);
            line-height: 1.6;
            overflow-x: hidden;
        }

        img { max-width: 100%; display: block; }
        a   { text-decoration: none; color: inherit; }
        ul  { list-style: none; }

        .container {
            width: min(1200px, 92vw);
            margin-inline: auto;
        }

        section { padding: 96px 0; }
        h2 {
            font-family: var(--font-display);
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 800;
            text-align: center;
            margin-bottom: 56px;
            position: relative;
        }
        h2::after {
            content: '';
            display: block;
            width: 48px; height: 4px;
            background: linear-gradient(90deg, var(--accent), var(--accent-2));
            border-radius: 2px;
            margin: 14px auto 0;
        }

        /* ============================================================
           NOISE TEXTURE OVERLAY
        ============================================================ */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 999;
            opacity: 0.4;
        }

        /* ============================================================
           NAVIGATION
        ============================================================ */
        header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            transition: background var(--transition), box-shadow var(--transition);
        }
        header.scrolled {
            background: rgba(5,13,26,0.92);
            backdrop-filter: blur(16px);
            box-shadow: 0 1px 0 rgba(0,194,255,0.12);
        }

        nav {
            height: var(--nav-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: min(1200px, 92vw);
            margin-inline: auto;
        }

        .logo {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo i {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.4rem;
        }
        .logo span { color: var(--accent); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-links a {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--grey-300);
            padding: 6px 14px;
            border-radius: 50px;
            transition: color var(--transition), background var(--transition);
        }
        .nav-links a:hover {
            color: var(--white);
            background: rgba(255,255,255,0.07);
        }
        .nav-links li:last-child a {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: var(--blue-900);
            font-weight: 600;
            padding: 7px 18px;
        }
        .nav-links li:last-child a:hover {
            opacity: 0.88;
        }

        /* Hamburger */
        .nav-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            flex-direction: column;
            gap: 5px;
            padding: 4px;
        }
        .nav-toggle span {
            display: block;
            width: 24px; height: 2px;
            background: var(--white);
            border-radius: 2px;
            transition: var(--transition);
        }

        /* ============================================================
           HERO
        ============================================================ */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            padding: 0 5vw;
        }

        /* animated gradient background */
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 50% 0%,  rgba(0,119,255,0.22) 0%, transparent 70%),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(0,194,255,0.12) 0%, transparent 60%),
                linear-gradient(180deg, var(--blue-800) 0%, var(--blue-900) 100%);
            animation: heroPulse 8s ease-in-out infinite alternate;
        }

        @keyframes heroPulse {
            from { opacity: 1; }
            to   { opacity: 0.75; }
        }

        /* decorative rings */
        .hero-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(0,194,255,0.08);
            animation: ringExpand 12s linear infinite;
        }
        .hero-ring:nth-child(1) { width: 600px; height: 600px; animation-delay: 0s; }
        .hero-ring:nth-child(2) { width: 900px; height: 900px; animation-delay: -4s; }
        .hero-ring:nth-child(3) { width:1200px; height:1200px; animation-delay: -8s; }

        @keyframes ringExpand {
            0%   { transform: scale(0.8); opacity: 0.6; }
            100% { transform: scale(1.1); opacity: 0; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 760px;
            animation: fadeUp 1s ease both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(32px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,194,255,0.1);
            border: 1px solid rgba(0,194,255,0.3);
            color: var(--accent);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 50px;
            margin-bottom: 28px;
        }
        .hero-badge i { font-size: 0.7rem; }

        .hero-content h1 {
            font-family: var(--font-display);
            font-size: clamp(2.2rem, 6vw, 4rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }
        .hero-content h1 em {
            font-style: normal;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-content p {
            font-size: 1.1rem;
            color: var(--grey-300);
            margin-bottom: 40px;
            font-weight: 300;
        }

        /* Search box */
        .searchBox {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50px;
            padding: 6px 6px 6px 24px;
            max-width: 560px;
            margin: 0 auto 20px;
            backdrop-filter: blur(8px);
            transition: border-color var(--transition), box-shadow var(--transition);
        }
        .searchBox:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0,194,255,0.15);
        }
        .searchInput {
            flex: 1;
            background: none;
            border: none;
            outline: none;
            color: var(--white);
            font-family: var(--font-body);
            font-size: 0.95rem;
        }
        .searchInput::placeholder { color: var(--grey-500); }
        .searchButton {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border: none;
            border-radius: 50px;
            width: 46px; height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: transform var(--transition), box-shadow var(--transition);
        }
        .searchButton:hover {
            transform: scale(1.06);
            box-shadow: 0 4px 20px rgba(0,194,255,0.5);
        }

        .location-info {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--grey-500);
            font-size: 0.85rem;
        }
        .location-info i { color: var(--accent); }

        /* ============================================================
           SERVICES
        ============================================================ */
        .services { background: var(--blue-800); }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 28px;
        }

        .service-card {
            border-radius: var(--radius-lg);
            padding: 48px 40px;
            position: relative;
            overflow: hidden;
            transition: transform var(--transition), box-shadow var(--transition);
            cursor: default;
        }
        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-glow);
        }

        .service-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: inherit;
            filter: brightness(1.08);
            z-index: 0;
            transition: opacity var(--transition);
            opacity: 0;
        }
        .service-card:hover::before { opacity: 1; }

        .service-card > * { position: relative; z-index: 1; }

        .mobile-service {
            background: linear-gradient(135deg, #003566 0%, #001d3d 100%);
            border: 1px solid rgba(0,194,255,0.2);
        }
        .local-service {
            background: linear-gradient(135deg, #0a1628 0%, #1a2d45 100%);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .service-icon {
            width: 60px; height: 60px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 24px;
        }
        .mobile-service .service-icon {
            background: rgba(0,194,255,0.15);
            color: var(--accent);
        }
        .local-service .service-icon {
            background: rgba(255,255,255,0.08);
            color: var(--grey-300);
        }

        .service-card h3 {
            font-family: var(--font-display);
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            margin-bottom: 12px;
        }
        .service-card p {
            color: var(--grey-300);
            font-size: 0.95rem;
            margin-bottom: 32px;
            line-height: 1.5;
        }

        /* ============================================================
           BUTTONS
        ============================================================ */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 50px;
            font-family: var(--font-body);
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: transform var(--transition), box-shadow var(--transition), opacity var(--transition);
        }
        .btn:hover { transform: translateY(-2px); }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: var(--blue-900);
            box-shadow: 0 4px 20px rgba(0,194,255,0.3);
        }
        .btn-primary:hover { box-shadow: 0 8px 30px rgba(0,194,255,0.5); }

        .btn-outline {
            background: transparent;
            color: var(--white);
            border: 1px solid rgba(255,255,255,0.25);
        }
        .btn-outline:hover {
            background: rgba(255,255,255,0.07);
            border-color: rgba(255,255,255,0.5);
        }

        /* ============================================================
           PROFESSIONALS
        ============================================================ */
        .professionals { background: var(--blue-900); }

        .professionals-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 24px;
        }

        .pro-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: var(--radius-md);
            padding: 28px 20px;
            text-align: center;
            transition: transform var(--transition), box-shadow var(--transition);
            backdrop-filter: blur(6px);
        }
        .pro-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-card);
        }

        .pro-card img {
            width: 80px; height: 80px;
            object-fit: cover;
            border-radius: 50%;
            margin: 0 auto 16px;
            border: 2px solid var(--accent);
        }
        .pro-card h3 {
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .pro-card .pro-label {
            font-size: 0.78rem;
            color: var(--grey-500);
            margin-bottom: 20px;
        }
        .pro-card .btn {
            width: 100%;
            justify-content: center;
            padding: 10px 20px;
            font-size: 0.85rem;
        }

        /* ============================================================
           BLOG
        ============================================================ */
        .blog { background: var(--blue-800); }

        .blog-posts {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 28px;
        }

        .blog-post {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: var(--radius-md);
            overflow: hidden;
            transition: transform var(--transition), box-shadow var(--transition);
        }
        .blog-post:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-card);
        }

        .blog-post img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            filter: brightness(0.8);
            transition: filter var(--transition), transform var(--transition);
        }
        .blog-post:hover img {
            filter: brightness(1);
            transform: scale(1.03);
        }

        .blog-post-body { padding: 24px; }
        .blog-tag {
            display: inline-block;
            background: rgba(0,194,255,0.1);
            color: var(--accent);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 50px;
            margin-bottom: 12px;
        }
        .blog-post h3 {
            font-family: var(--font-display);
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 10px;
        }
        .blog-post p {
            font-size: 0.88rem;
            color: var(--grey-300);
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .read-more .btn {
            font-size: 0.82rem;
            padding: 9px 20px;
        }

        /* ============================================================
           CONTACT
        ============================================================ */
        .contact { background: var(--blue-900); }

        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 64px;
            align-items: start;
        }

        .contact-info h3 {
            font-family: var(--font-display);
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 16px;
        }
        .contact-info p {
            color: var(--grey-300);
            font-size: 0.95rem;
            margin-bottom: 32px;
        }
        .contact-detail {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }
        .contact-detail-icon {
            width: 44px; height: 44px;
            background: rgba(0,194,255,0.1);
            border: 1px solid rgba(0,194,255,0.2);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            color: var(--accent);
            flex-shrink: 0;
        }
        .contact-detail span {
            font-size: 0.9rem;
            color: var(--grey-300);
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--grey-300);
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .contact-form input,
        .contact-form textarea {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius-sm);
            padding: 14px 18px;
            color: var(--white);
            font-family: var(--font-body);
            font-size: 0.95rem;
            outline: none;
            transition: border-color var(--transition), box-shadow var(--transition);
        }
        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0,194,255,0.12);
        }
        .contact-form input::placeholder,
        .contact-form textarea::placeholder { color: var(--grey-700); }
        .contact-form textarea {
            resize: vertical;
            min-height: 130px;
        }
        .contact-form .btn {
            align-self: flex-start;
            padding: 14px 36px;
            font-size: 0.95rem;
        }

        /* ============================================================
           FOOTER
        ============================================================ */
        footer {
            background: var(--blue-800);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 64px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            gap: 48px;
            width: min(1200px, 92vw);
            margin-inline: auto;
            padding-bottom: 48px;
        }

        .footer-section h4 {
            font-family: var(--font-display);
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 18px;
            color: var(--white);
        }
        .footer-section p,
        .footer-section li {
            font-size: 0.88rem;
            color: var(--grey-500);
            line-height: 1.8;
        }
        .footer-section ul li a {
            color: var(--grey-500);
            transition: color var(--transition);
        }
        .footer-section ul li a:hover { color: var(--accent); }

        .footer-logo {
            font-family: var(--font-display);
            font-size: 1.3rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }
        .footer-logo i { color: var(--accent); }
        .footer-logo span { color: var(--accent); }

        .footer-socials {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .footer-socials a {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: var(--grey-500);
            font-size: 0.85rem;
            transition: var(--transition);
        }
        .footer-socials a:hover {
            background: rgba(0,194,255,0.15);
            color: var(--accent);
            border-color: rgba(0,194,255,0.3);
        }

        .footer-contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.88rem;
            color: var(--grey-500);
            margin-bottom: 10px;
        }
        .footer-contact-item i { color: var(--accent); font-size: 0.8rem; }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 20px 0;
            text-align: center;
        }
        .footer-bottom p {
            font-size: 0.82rem;
            color: var(--grey-700);
            width: min(1200px, 92vw);
            margin-inline: auto;
        }

        /* ============================================================
           SCROLL ANIMATIONS
        ============================================================ */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: none;
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 900px) {
            .contact-wrapper { grid-template-columns: 1fr; gap: 40px; }
            .footer-content  { grid-template-columns: 1fr 1fr; }
            .form-row        { grid-template-columns: 1fr; }
        }

        @media (max-width: 680px) {
            .nav-links { display: none; flex-direction: column; position: absolute; top: var(--nav-h); left: 0; right: 0; background: var(--blue-800); padding: 20px; gap: 4px; border-bottom: 1px solid rgba(255,255,255,0.08); }
            .nav-links.open { display: flex; }
            .nav-toggle { display: flex; }
            .footer-content { grid-template-columns: 1fr; gap: 32px; }
            h2 { margin-bottom: 36px; }
            section { padding: 72px 0; }
        }
    </style>
</head>

<body>

    <!-- ── HEADER ──────────────────────────────────────────────── -->
    <header id="main-header">
        <nav>
            <a href="#" class="logo">
                <i class="fas fa-car"></i>
                Wash<span>Car</span>
            </a>

            <ul class="nav-links" id="nav-links">
                <li><a href="#home">Accueil</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#professionals">Professionnels</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#contact">Contact</a></li>
                {{-- <li><a href="{{ route('dashboard') }}">Dashboard</a></li> --}}
                <li><a href="#">LOGIN</a></li>
            </ul>

            <button class="nav-toggle" id="nav-toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </nav>
    </header>


    <!-- ── HERO ────────────────────────────────────────────────── -->
    <main>
        <section id="home" class="hero">
            <div class="hero-ring"></div>
            <div class="hero-ring"></div>
            <div class="hero-ring"></div>

            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-bolt"></i>
                    Réservation rapide &amp; facile
                </div>

                <h1>Trouvez le meilleur<br><em>service de lavage</em><br>près de chez vous</h1>
                <p>Sans eau, sans rinçage, à la main… Réservez en ligne en quelques secondes.</p>

                <div class="searchBox">
                    <input class="searchInput" type="text" placeholder="Rechercher un service (ex : lavage mobile, centre auto…)">
                    <button class="searchButton" aria-label="Rechercher">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 29 29" fill="none">
                            <g clip-path="url(#clip0_2_17)">
                                <g filter="url(#filter0_d_2_17)">
                                    <path d="M23.7953 23.9182L19.0585 19.1814M19.0585 19.1814C19.8188 18.4211 20.4219 17.5185 20.8333 16.5251C21.2448 15.5318 21.4566 14.4671 21.4566 13.3919C21.4566 12.3167 21.2448 11.252 20.8333 10.2587C20.4219 9.2653 19.8188 8.36271 19.0585 7.60242C18.2982 6.84214 17.3956 6.23905 16.4022 5.82759C15.4089 5.41612 14.3442 5.20435 13.269 5.20435C12.1938 5.20435 11.1291 5.41612 10.1358 5.82759C9.1424 6.23905 8.23981 6.84214 7.47953 7.60242C5.94407 9.13789 5.08145 11.2204 5.08145 13.3919C5.08145 15.5634 5.94407 17.6459 7.47953 19.1814C9.01499 20.7168 11.0975 21.5794 13.269 21.5794C15.4405 21.5794 17.523 20.7168 19.0585 19.1814Z" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </g>
                            <defs>
                                <filter id="filter0_d_2_17" x="-0.418549" y="3.70435" width="29.7139" height="29.7139" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                    <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                                    <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                                    <feOffset dy="4"></feOffset><feGaussianBlur stdDeviation="2"></feGaussianBlur>
                                    <feComposite in2="hardAlpha" operator="out"></feComposite>
                                    <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"></feColorMatrix>
                                    <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2_17"></feBlend>
                                    <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2_17" result="shape"></feBlend>
                                </filter>
                                <clipPath id="clip0_2_17"><rect width="28.0702" height="28.0702" fill="white" transform="translate(0.403503 0.526367)"></rect></clipPath>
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


        <!-- ── SERVICES ──────────────────────────────────────────── -->
        <section id="services" class="services">
            <div class="container">
                <h2 class="reveal">Nos Catégories de Services</h2>
                <div class="services-grid">

                    <div class="service-card mobile-service reveal reveal-delay-1">
                        <div class="service-icon"><i class="fas fa-truck"></i></div>
                        <h3>LAVAGE MOBILE</h3>
                        <p>Lavage écologique à domicile ou au bureau — nous venons à vous.</p>
                        {{-- <a href="{{ url('lavage-mobile') }}"> --}}
                        <a href="{{ url('lavage-mobile') }}">
                            <button class="btn btn-primary">Explorer <i class="fas fa-arrow-right"></i></button>
                        </a>
                    </div>

                    <div class="service-card local-service reveal reveal-delay-2">
                        <div class="service-icon"><i class="fas fa-building"></i></div>
                        <h3>LAVAGE LOCAL</h3>
                        <p>Lavage professionnel en centre spécialisé avec équipements haute gamme.</p>
                        {{-- <a href="{{ url('lavage-local') }}"> --}}
                        <a href="{{ url('lavage-local') }}">
                            <button class="btn btn-outline">Explorer <i class="fas fa-arrow-right"></i></button>
                        </a>
                    </div>

                </div>
            </div>
        </section>


        <!-- ── PROFESSIONALS ─────────────────────────────────────── -->
        <section id="professionals" class="professionals">
            <div class="container">
                <h2 class="reveal">Professionnels Recommandés</h2>
                <div class="professionals-list">

                    {{-- @foreach($recommended as $lavage) --}}
                    {{-- DEMO CARDS (remove when using real data) --}}
                    <div class="pro-card reveal reveal-delay-1">
                        <img src="https://i.pravatar.cc/150?img=11" alt="Pro">
                        <h3>Hassan Karim</h3>
                        <p class="pro-label">Lavage Mobile · Casablanca</p>
                        <button class="btn btn-primary">Réserver</button>
                    </div>
                    <div class="pro-card reveal reveal-delay-2">
                        <img src="https://i.pravatar.cc/150?img=32" alt="Pro">
                        <h3>Youssef Bahi</h3>
                        <p class="pro-label">Centre Spécialisé · Rabat</p>
                        <button class="btn btn-primary">Réserver</button>
                    </div>
                    <div class="pro-card reveal reveal-delay-3">
                        <img src="https://i.pravatar.cc/150?img=57" alt="Pro">
                        <h3>Karim Idrissi</h3>
                        <p class="pro-label">Lavage Écologique · Marrakech</p>
                        <button class="btn btn-primary">Réserver</button>
                    </div>
                    {{-- @endforeach --}}

                </div>
            </div>
        </section>


        <!-- ── BLOG ──────────────────────────────────────────────── -->
        <section id="blog" class="blog">
            <div class="container">
                <h2 class="reveal">Conseils Lavage</h2>
                <div class="blog-posts">

                    <article class="blog-post reveal reveal-delay-1">
                        <img src="https://images.unsplash.com/photo-1520340356584-f9917d1eea6f?w=600&q=80" alt="Lavage Auto">
                        <div class="blog-post-body">
                            <span class="blog-tag">Astuce</span>
                            <h3>Les avantages du lavage mobile</h3>
                            <p>Découvrez pourquoi le lavage mobile est la solution idéale pour garder votre voiture propre sans se déplacer.</p>
                            {{-- <a href="{{ url('blogs') }}" class="read-more"> --}}
                            <a href="#" class="read-more">
                                <button class="btn btn-outline">Lire la suite</button>
                            </a>
                        </div>
                    </article>

                    <article class="blog-post reveal reveal-delay-2">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80" alt="Lavage Écologique">
                        <div class="blog-post-body">
                            <span class="blog-tag">Écologie</span>
                            <h3>Comment choisir un service de lavage écologique</h3>
                            <p>Apprenez à identifier les services de lavage respectueux de l'environnement pour votre véhicule.</p>
                            <a href="#" class="read-more">
                                <button class="btn btn-outline">Lire la suite</button>
                            </a>
                        </div>
                    </article>

                </div>
            </div>
        </section>


        <!-- ── CONTACT ───────────────────────────────────────────── -->
        <section id="contact" class="contact">
            <div class="container">
                <h2 class="reveal">Contactez-nous</h2>

                <div class="contact-wrapper">
                    <div class="contact-info reveal">
                        <h3>Nous sommes<br>à votre écoute</h3>
                        <p>Une question, un partenariat ou une suggestion ? Écrivez-nous, nous répondons sous 24h.</p>

                        <div class="contact-detail">
                            <div class="contact-detail-icon"><i class="fas fa-phone"></i></div>
                            <span>+212 6 23 45 67 89</span>
                        </div>
                        <div class="contact-detail">
                            <div class="contact-detail-icon"><i class="fas fa-envelope"></i></div>
                            <span>carwash@gmail.com</span>
                        </div>
                        <div class="contact-detail">
                            <div class="contact-detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <span>Rabat, Maroc</span>
                        </div>
                    </div>

                    <form class="contact-form reveal reveal-delay-1">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nom</label>
                                <input id="name" type="text" placeholder="Votre nom" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Téléphone</label>
                                <input id="phone" type="tel" placeholder="+212 6 XX XX XX XX" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input id="email" type="email" placeholder="votre@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" placeholder="Votre message…" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            Envoyer <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>


    <!-- ── FOOTER ────────────────────────────────────────────────── -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <div class="footer-logo">
                    <i class="fas fa-car"></i>
                    Wash<span>Car</span>
                </div>
                <p>Votre plateforme de confiance pour tous vos besoins de lavage automobile au Maroc.</p>
                <div class="footer-socials">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Liens Utiles</h4>
                <ul>
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">Conditions d'utilisation</a></li>
                    <li><a href="#">Politique de confidentialité</a></li>
                    <li><a href="#">Devenir partenaire</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contact</h4>
                <div class="footer-contact-item"><i class="fas fa-phone"></i> +212 6 23 45 67 89</div>
                <div class="footer-contact-item"><i class="fas fa-envelope"></i> carwash@gmail.com</div>
                <div class="footer-contact-item"><i class="fas fa-map-marker-alt"></i> Rabat, Maroc</div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 WashCar. Tous droits réservés.</p>
        </div>
    </footer>


    <!-- ── SCRIPTS ───────────────────────────────────────────────── -->
    <script>
        // Sticky header
        const header = document.getElementById('main-header');
        window.addEventListener('scroll', () => {
            header.classList.toggle('scrolled', window.scrollY > 20);
        });

        // Mobile nav toggle
        const toggle = document.getElementById('nav-toggle');
        const navLinks = document.getElementById('nav-links');
        toggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });

        // Scroll reveal
        const revealEls = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach(el => observer.observe(el));
    </script>

</body>
</html>