<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lavage->name }} — WashCar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ============================================================
           DESIGN TOKENS — unified WashCar system
        ============================================================ */
        :root {
            --blue-900:    #050d1a;
            --blue-800:    #0a1628;
            --blue-700:    #0d2045;
            --accent:      #00c2ff;
            --accent-2:    #0077ff;
            --white:       #ffffff;
            --grey-300:    #c8d6e5;
            --grey-500:    #8fa3ba;
            --grey-700:    #3d5166;
            --card-bg:     rgba(255,255,255,0.04);
            --card-border: rgba(0,194,255,0.15);
            --radius-sm:   10px;
            --radius-md:   18px;
            --radius-lg:   28px;
            --shadow-card: 0 8px 40px rgba(0,0,0,0.35);
            --shadow-glow: 0 0 40px rgba(0,194,255,0.25);
            --font-display:'Syne', sans-serif;
            --font-body:   'DM Sans', sans-serif;
            --nav-h:       72px;
            --ease:        0.3s cubic-bezier(0.4,0,0.2,1);
        }

        /* ── Reset ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html  { scroll-behavior: smooth; }
        body  { font-family: var(--font-body); background: var(--blue-900); color: var(--white); line-height: 1.6; overflow-x: hidden; min-height: 100vh; }
        img   { max-width: 100%; display: block; }
        a     { text-decoration: none; color: inherit; }
        ul    { list-style: none; }
        .container { width: min(1000px, 92vw); margin-inline: auto; }

        /* ── Noise overlay ── */
        body::before {
            content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 999; opacity: .35;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        }

        /* ============================================================
           NAVIGATION
        ============================================================ */
        header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(5,13,26,.92); backdrop-filter: blur(16px);
            box-shadow: 0 1px 0 rgba(0,194,255,.12);
        }
        nav {
            height: var(--nav-h); display: flex; align-items: center;
            justify-content: space-between;
            width: min(1200px, 92vw); margin-inline: auto;
        }
        .logo {
            font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;
            display: flex; align-items: center; gap: 10px;
        }
        .logo i {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .logo span { color: var(--accent); }

        .nav-links { display: flex; align-items: center; gap: 6px; }
        .nav-links a {
            font-size: .875rem; font-weight: 500; color: var(--grey-300);
            padding: 6px 14px; border-radius: 50px;
            transition: color var(--ease), background var(--ease);
        }
        .nav-links a:hover { color: var(--white); background: rgba(255,255,255,.07); }
        .nav-links li:last-child a {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: var(--blue-900); font-weight: 700; padding: 7px 18px;
        }

        .btn-back {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12);
            color: var(--grey-300); font-family: var(--font-body);
            font-size: .82rem; font-weight: 500;
            padding: 7px 16px; border-radius: 50px; cursor: pointer;
            transition: background var(--ease), color var(--ease);
        }
        .btn-back:hover { background: rgba(255,255,255,.12); color: var(--white); }

        .nav-toggle {
            display: none; background: none; border: none; cursor: pointer;
            flex-direction: column; gap: 5px; padding: 4px;
        }
        .nav-toggle span { display: block; width: 24px; height: 2px; background: var(--white); border-radius: 2px; }

        /* ============================================================
           HERO PHOTO — full-width banner
        ============================================================ */
        .detail-hero {
            position: relative;
            height: 420px;
            margin-top: var(--nav-h);
            overflow: hidden;
        }
        .detail-hero img {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(.55);
            transition: transform 8s ease;
        }
        .detail-hero:hover img { transform: scale(1.04); }

        /* gradient overlay bottom */
        .detail-hero::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, transparent 40%, var(--blue-900) 100%);
        }

        /* decorative rings on hero */
        .hero-ring {
            position: absolute; border-radius: 50%;
            border: 1px solid rgba(0,194,255,.08);
            animation: ringExpand 12s linear infinite;
            z-index: 1;
        }
        .hero-ring:nth-child(2) { width: 500px; height: 500px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: 0s; }
        .hero-ring:nth-child(3) { width: 750px; height: 750px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: -4s; }
        @keyframes ringExpand {
            0%   { opacity: .5; scale: .9; }
            100% { opacity: 0;  scale: 1.15; }
        }

        /* overlaid title on hero */
        .hero-overlay {
            position: absolute; bottom: 0; left: 0; right: 0;
            z-index: 2; padding: 0 0 40px;
            width: min(1000px, 92vw); margin-inline: auto;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(0,194,255,.12); border: 1px solid rgba(0,194,255,.3);
            color: var(--accent); font-size: .72rem; font-weight: 700;
            letter-spacing: .1em; text-transform: uppercase;
            padding: 4px 12px; border-radius: 50px; margin-bottom: 12px;
        }
        .hero-overlay h1 {
            font-family: var(--font-display);
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 800; line-height: 1.1;
            text-shadow: 0 2px 20px rgba(0,0,0,.5);
        }
        .hero-rating {
            display: inline-flex; align-items: center; gap: 6px;
            margin-top: 10px;
            background: rgba(5,13,26,.7); backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,.1);
            padding: 5px 14px; border-radius: 50px;
            font-size: .85rem; font-weight: 600;
        }
        .hero-rating .stars { color: #f5c842; letter-spacing: 2px; font-size: .8rem; }
        .hero-rating span   { color: var(--grey-500); font-size: .78rem; }

        /* ============================================================
           MAIN LAYOUT — sidebar + content
        ============================================================ */
        .detail-layout {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 32px;
            padding: 48px 0 96px;
        }

        /* ── Section titles ── */
        .section-title {
            font-family: var(--font-display);
            font-size: 1rem; font-weight: 800;
            letter-spacing: .06em; text-transform: uppercase;
            color: var(--accent);
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 18px;
        }
        .section-title::after {
            content: ''; flex: 1; height: 1px;
            background: rgba(0,194,255,.15);
        }

        /* ── Info block ── */
        .info-block {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: var(--radius-md); padding: 28px;
            margin-bottom: 24px;
            animation: fadeUp .5s ease both;
        }
        .info-block:nth-child(2) { animation-delay: .08s; }
        .info-block:nth-child(3) { animation-delay: .14s; }
        .info-block:nth-child(4) { animation-delay: .20s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Info rows */
        .info-rows { display: flex; flex-direction: column; gap: 14px; }
        .info-row {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 12px 14px;
            background: rgba(255,255,255,.03);
            border: 1px solid rgba(255,255,255,.06);
            border-radius: var(--radius-sm);
            transition: border-color var(--ease), background var(--ease);
        }
        .info-row:hover { border-color: rgba(0,194,255,.2); background: rgba(0,194,255,.04); }
        .info-row-icon {
            width: 36px; height: 36px; flex-shrink: 0;
            background: rgba(0,194,255,.1); border: 1px solid rgba(0,194,255,.2);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: var(--accent); font-size: .85rem;
        }
        .info-row-body label {
            display: block; font-size: .68rem; font-weight: 700;
            letter-spacing: .08em; text-transform: uppercase;
            color: var(--grey-500); margin-bottom: 2px;
        }
        .info-row-body span { font-size: .92rem; color: var(--grey-300); font-weight: 500; }

        /* Description */
        .desc-text { font-size: .95rem; color: var(--grey-300); line-height: 1.75; }

        /* ============================================================
           GALLERY
        ============================================================ */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 10px;
        }
        .gallery-item {
            position: relative; border-radius: var(--radius-sm); overflow: hidden;
            aspect-ratio: 1; cursor: pointer;
            border: 1px solid rgba(255,255,255,.07);
            transition: transform var(--ease), box-shadow var(--ease), border-color var(--ease);
        }
        .gallery-item:hover { transform: scale(1.04); box-shadow: var(--shadow-card); border-color: rgba(0,194,255,.3); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; filter: brightness(.85); transition: filter var(--ease); }
        .gallery-item:hover img { filter: brightness(1); }

        /* ============================================================
           PACKS — sidebar card
        ============================================================ */
        .sidebar { display: flex; flex-direction: column; gap: 24px; }

        .sidebar-card {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: var(--radius-md); padding: 28px;
            animation: fadeUp .5s .1s ease both;
        }

        .packs-list { display: flex; flex-direction: column; gap: 10px; }
        .pack-item {
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.07);
            border-radius: var(--radius-sm); padding: 12px 16px;
            transition: border-color var(--ease), background var(--ease);
            cursor: default;
        }
        .pack-item:hover { border-color: rgba(0,194,255,.25); background: rgba(0,194,255,.06); }
        .pack-name  { font-size: .9rem; font-weight: 500; color: var(--grey-300); }
        .pack-price { font-size: .95rem; font-weight: 700; color: var(--accent); white-space: nowrap; }

        /* ── Reserve button ── */
        .btn-reservation {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px;
            padding: 15px 20px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: var(--blue-900); font-family: var(--font-body);
            font-size: 1rem; font-weight: 700;
            border: none; border-radius: 50px; cursor: pointer;
            box-shadow: 0 4px 24px rgba(0,194,255,.35);
            transition: transform var(--ease), box-shadow var(--ease);
            text-align: center;
        }
        .btn-reservation:hover { transform: translateY(-3px); box-shadow: 0 10px 36px rgba(0,194,255,.5); }
        .btn-reservation:active { transform: scale(.97); }

        .btn-login-link {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 14px 20px;
            background: transparent; border: 1px solid rgba(255,255,255,.2);
            color: var(--grey-300); font-family: var(--font-body);
            font-size: .92rem; font-weight: 600;
            border-radius: 50px; cursor: pointer;
            transition: background var(--ease), border-color var(--ease), color var(--ease);
        }
        .btn-login-link:hover { background: rgba(255,255,255,.07); border-color: rgba(255,255,255,.4); color: var(--white); }

        /* contact mini card in sidebar */
        .contact-mini { display: flex; flex-direction: column; gap: 12px; }
        .contact-mini-item {
            display: flex; align-items: center; gap: 12px;
            font-size: .88rem; color: var(--grey-300);
        }
        .contact-mini-item i {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(0,194,255,.1); border: 1px solid rgba(0,194,255,.2);
            display: flex; align-items: center; justify-content: center;
            color: var(--accent); font-size: .78rem; flex-shrink: 0;
        }

        /* ============================================================
           ALERTS
        ============================================================ */
        .alert {
            padding: 13px 18px; border-radius: var(--radius-sm);
            font-size: .88rem; font-weight: 500; margin-bottom: 16px;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .alert-success { background: rgba(0,194,255,.1); border: 1px solid rgba(0,194,255,.3); color: var(--accent); }
        .alert-error   { background: rgba(255,80,80,.1); border: 1px solid rgba(255,80,80,.3); color: #ff8080; }
        .alert i { flex-shrink: 0; margin-top: 1px; }

        /* ============================================================
           MODAL
        ============================================================ */
        .modal {
            position: fixed; inset: 0;
            background: rgba(5,13,26,.88); backdrop-filter: blur(14px);
            z-index: 200; display: none;
            align-items: center; justify-content: center; padding: 20px;
        }
        .modal.open { display: flex; animation: fadeIn .25s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .modal-box {
            background: var(--blue-800); border: 1px solid rgba(0,194,255,.2);
            border-radius: var(--radius-lg); padding: 40px;
            width: min(500px, 100%); position: relative;
            box-shadow: 0 24px 80px rgba(0,0,0,.5), var(--shadow-glow);
            animation: slideUp .3s cubic-bezier(.4,0,.2,1);
        }
        @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .modal-close-btn {
            position: absolute; top: 18px; right: 18px;
            background: rgba(255,255,255,.07); border: none; color: var(--grey-300);
            width: 34px; height: 34px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: .9rem;
            transition: background var(--ease), color var(--ease);
        }
        .modal-close-btn:hover { background: rgba(255,255,255,.14); color: var(--white); }

        .modal-header { display: flex; align-items: center; gap: 14px; margin-bottom: 28px; }
        .modal-icon {
            width: 52px; height: 52px; flex-shrink: 0;
            background: rgba(0,194,255,.12); border: 1px solid rgba(0,194,255,.3);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            color: var(--accent); font-size: 1.3rem;
        }
        .modal-header h3 { font-family: var(--font-display); font-size: 1.2rem; font-weight: 800; margin-bottom: 3px; }
        .modal-header p  { font-size: .8rem; color: var(--grey-500); }

        .modal-form { display: flex; flex-direction: column; gap: 16px; }
        .modal-form label {
            display: block; font-size: .75rem; font-weight: 600;
            letter-spacing: .05em; text-transform: uppercase;
            color: var(--grey-300); margin-bottom: 6px;
        }
        .modal-form select,
        .modal-form input[type="date"],
        .modal-form input[type="time"] {
            width: 100%;
            background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1);
            border-radius: var(--radius-sm); padding: 12px 16px;
            color: var(--white); font-family: var(--font-body); font-size: .92rem;
            outline: none;
            transition: border-color var(--ease), box-shadow var(--ease);
        }
        .modal-form select:focus,
        .modal-form input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,194,255,.12); }
        .modal-form select option { background: var(--blue-800); }
        .modal-form input[type="date"]::-webkit-calendar-picker-indicator,
        .modal-form input[type="time"]::-webkit-calendar-picker-indicator { filter: invert(1) opacity(.5); }

        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .btn-confirm {
            width: 100%; margin-top: 6px;
            padding: 14px; background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: var(--blue-900); font-family: var(--font-body);
            font-size: .95rem; font-weight: 700; border: none; border-radius: 50px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 4px 20px rgba(0,194,255,.3);
            transition: transform var(--ease), box-shadow var(--ease);
        }
        .btn-confirm:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(0,194,255,.5); }

        /* ============================================================
           FOOTER
        ============================================================ */
        footer {
            background: var(--blue-800); border-top: 1px solid rgba(255,255,255,.06);
            padding: 32px 0; text-align: center;
            font-size: .82rem; color: var(--grey-700);
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 820px) {
            .detail-layout { grid-template-columns: 1fr; }
            .sidebar { order: -1; }
            .detail-hero { height: 280px; }
        }
        @media (max-width: 680px) {
            .nav-links { display: none; flex-direction: column; position: absolute; top: var(--nav-h); left: 0; right: 0; background: var(--blue-800); padding: 20px; gap: 4px; border-bottom: 1px solid rgba(255,255,255,.08); }
            .nav-links.open { display: flex; }
            .nav-toggle { display: flex; }
            .modal-box { padding: 28px 20px; }
            .form-row-2 { grid-template-columns: 1fr; }
            .gallery-grid { grid-template-columns: repeat(3, 1fr); }
        }
    </style>
</head>

<body>

    {{-- ── HEADER ──────────────────────────────────── --}}
    <header>
        <nav>
  <div class="nav-logo">
  <a href="#" class="logo">
                <i class="fas fa-car"></i>
                Wash<span>Car</span>
            </a>
  </div>
  <div class="nav-links">
    <a href="#accueil">Accueil</a>
    <a href="#services">Services</a>
    <a href="#professionnels recommandés">Professionnels</a>
    <a href="#blog">Blog</a>
    <a href="#contact">Contact</a>
      <button class="btn btn-primary" onclick="openModal('login')">Connexion</button>
  </div>
  
</nav>
    </header>


    {{-- ── HERO PHOTO ───────────────────────────────── --}}
    <div class="detail-hero">
        <div class="hero-ring"></div>
        <div class="hero-ring"></div>
        <img src="{{ asset('storage/' . $lavage->photo) }}" alt="{{ $lavage->name }}">

        <div class="hero-overlay container">
            <div class="hero-badge">
                <i class="fas fa-car-wash"></i>
                {{ ucfirst($lavage->type ?? 'Lavage') }}
            </div>
            <h1>{{ $lavage->name }}</h1>
            <div class="hero-rating">
                <span class="stars">★★★★½</span>
                4.5
                <span>(120 avis)</span>
            </div>
        </div>
    </div>


    {{-- ── MAIN CONTENT ─────────────────────────────── --}}
    <main>
        <div class="container">
            <div class="detail-layout">

                {{-- ── LEFT COLUMN ── --}}
                <div class="detail-main">

                    {{-- Flash --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- ── Informations ── --}}
                    <div class="info-block">
                        <p class="section-title"><i class="fas fa-info-circle"></i> Informations</p>
                        <div class="info-rows">
                            <div class="info-row">
                                <div class="info-row-icon"><i class="fas fa-tag"></i></div>
                                <div class="info-row-body">
                                    <label>Type</label>
                                    <span>{{ ucfirst($lavage->type ?? '—') }}</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row-icon"><i class="fas fa-phone"></i></div>
                                <div class="info-row-body">
                                    <label>Téléphone</label>
                                    <span>{{ $lavage->telephone ?? '—' }}</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="info-row-body">
                                    <label>Adresse</label>
                                    <span>{{ $lavage->localisation ?? '—' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ── Description ── --}}
                    @if ($lavage->description)
                    <div class="info-block">
                        <p class="section-title"><i class="fas fa-align-left"></i> Description</p>
                        <p class="desc-text">{{ $lavage->description }}</p>
                    </div>
                    @endif

                    {{-- ── Galerie ── --}}
                    @if ($lavage->images->isNotEmpty())
                    <div class="info-block">
                        <p class="section-title"><i class="fas fa-images"></i> Galerie</p>
                        <div class="gallery-grid">
                            @foreach ($lavage->images as $img)
                                <div class="gallery-item">
                                    <img src="{{ asset('storage/' . $img->image) }}"
                                         alt="Photo {{ $loop->iteration }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>{{-- /detail-main --}}


                {{-- ── RIGHT SIDEBAR ── --}}
                <aside class="sidebar">

                    {{-- Packs --}}
                    @if ($lavage->packs->isNotEmpty())
                    <div class="sidebar-card">
                        <p class="section-title"><i class="fas fa-layer-group"></i> Formules</p>
                        <div class="packs-list">
                            @foreach ($lavage->packs as $pack)
                                <div class="pack-item">
                                    <span class="pack-name">{{ $pack->name }}</span>
                                    <span class="pack-price">{{ $pack->price }} DH</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- CTA réservation --}}
                    <div class="sidebar-card">
                        <p class="section-title"><i class="fas fa-calendar-check"></i> Réservation</p>

                        @auth
                            @if (Auth::id() !== $lavage->user_id)
                                <button class="btn-reservation" onclick="openModal()">
                                    <i class="fas fa-calendar-check"></i>
                                    Réserver maintenant
                                </button>
                            @else
                                <p style="color:var(--grey-500);font-size:.88rem;">
                                    Vous êtes propriétaire de ce lavage.
                                </p>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-login-link">
                                <i class="fas fa-lock"></i>
                                Se connecter pour réserver
                            </a>
                        @endauth
                    </div>

                    {{-- Contact mini --}}
                    <div class="sidebar-card">
                        <p class="section-title"><i class="fas fa-headset"></i> Contact</p>
                        <div class="contact-mini">
                            @if ($lavage->telephone)
                            <div class="contact-mini-item">
                                <i class="fas fa-phone"></i>
                                {{ $lavage->telephone }}
                            </div>
                            @endif
                            @if ($lavage->localisation)
                            <div class="contact-mini-item">
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $lavage->localisation }}
                            </div>
                            @endif
                        </div>
                    </div>

                </aside>

            </div>{{-- /detail-layout --}}
        </div>
    </main>


    {{-- ── FOOTER ──────────────────────────────────── --}}
    <footer>
        <p>© 2026 WashCar — Tous droits réservés.</p>
    </footer>


    {{-- ── RESERVATION MODAL ────────────────────────── --}}
    @auth
    @if (Auth::id() !== $lavage->user_id)
    <div id="modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-box">

            <button class="modal-close-btn" onclick="closeModal()" aria-label="Fermer">
                <i class="fas fa-times"></i>
            </button>

            <div class="modal-header">
                <div class="modal-icon"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <h3 id="modal-title">Réservation</h3>
                    <p>{{ $lavage->name }}</p>
                </div>
            </div>

            {{-- Flash inside modal --}}
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('reservation.store') }}" class="modal-form">
                @csrf
                <input type="hidden" name="lavage_id" value="{{ $lavage->id }}">

                <div>
                    <label for="pack_id">Formule</label>
                    <select name="pack_id" id="pack_id" required>
                        <option value="" disabled selected>— Choisir une formule —</option>
                        @foreach ($lavage->packs as $pack)
                            <option value="{{ $pack->id }}">
                                {{ $pack->name }} — {{ $pack->price }} DH
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row-2">
                    <div>
                        <label for="res-date">Date</label>
                        <input type="date" id="res-date" name="date" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label for="res-time">Heure</label>
                        <input type="time" id="res-time" name="time" required>
                    </div>
                </div>

                <button type="submit" class="btn-confirm">
                    <i class="fas fa-check-circle"></i> Confirmer la réservation
                </button>
            </form>

        </div>
    </div>
    @endif
    @endauth


    <script>
        // Mobile nav
        document.getElementById('nav-toggle').addEventListener('click', () => {
            document.getElementById('nav-links').classList.toggle('open');
        });

        // Modal
        function openModal() {
            document.getElementById('modal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeModal() {
            document.getElementById('modal').classList.remove('open');
            document.body.style.overflow = '';
        }

        // Close on backdrop
        const modalEl = document.getElementById('modal');
        if (modalEl) {
            modalEl.addEventListener('click', e => { if (e.target === modalEl) closeModal(); });
        }

        // Close on Escape
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

        // Re-open modal if validation errors exist
        @if ($errors->any())
            document.addEventListener('DOMContentLoaded', openModal);
        @endif

        // Set today as min date
        const dateInput = document.getElementById('res-date');
        if (dateInput) dateInput.value = new Date().toISOString().split('T')[0];
    </script>

</body>
</html>