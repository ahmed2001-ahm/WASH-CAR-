<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lavage Mobile — WashCar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ============================================================
           DESIGN TOKENS — same as washcar main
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
        body  { font-family: var(--font-body); background: var(--blue-900); color: var(--white); line-height: 1.6; overflow-x: hidden; }
        img   { max-width: 100%; display: block; }
        a     { text-decoration: none; color: inherit; }
        ul    { list-style: none; }

        .container { width: min(1200px, 92vw); margin-inline: auto; }

        /* noise overlay */
        body::before {
            content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 999; opacity: .35;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        }

        /* ── Header / Nav ── */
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

        /* page active — bouton plein cyan */
        .nav-links li.active a {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: var(--blue-900); font-weight: 700; padding: 7px 18px;
        }
        /* bouton CTA (Profil) — outline */
        .nav-links li.nav-cta a {
            border: 1px solid rgba(0,194,255,.4);
            color: var(--accent); font-weight: 600; padding: 6px 16px;
        }
        .nav-links li.nav-cta a:hover {
            background: rgba(0,194,255,.1); color: var(--white);
        }
        .nav-toggle {
            display: none; background: none; border: none; cursor: pointer;
            flex-direction: column; gap: 5px; padding: 4px;
        }
        .nav-toggle span { display: block; width: 24px; height: 2px; background: var(--white); border-radius: 2px; }

        /* ── Page Hero — accent vert-turquoise pour différencier de Local ── */
        .page-hero {
            padding-top: calc(var(--nav-h) + 72px);
            padding-bottom: 64px;
            background:
                radial-gradient(ellipse 70% 55% at 30% -5%, rgba(0,194,255,.2) 0%, transparent 65%),
                radial-gradient(ellipse 50% 40% at 80% 100%, rgba(0,80,200,.15) 0%, transparent 60%),
                var(--blue-800);
            text-align: center; position: relative; overflow: hidden;
        }
        .page-hero::after {
            content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0,194,255,.3), transparent);
        }

        /* decorative truck silhouette */
        .hero-truck {
            position: absolute; right: 6%; bottom: 0;
            font-size: 10rem; color: rgba(0,194,255,.05);
            line-height: 1; pointer-events: none;
            animation: truckFloat 6s ease-in-out infinite alternate;
        }
        @keyframes truckFloat {
            from { transform: translateY(0) rotate(-2deg); }
            to   { transform: translateY(-12px) rotate(2deg); }
        }

        .hero-rings {
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: flex-start;
            pointer-events: none; padding-left: 5%;
        }
        .hero-ring {
            position: absolute; border-radius: 50%;
            border: 1px solid rgba(0,194,255,.06);
        }
        .hero-ring:nth-child(1) { width: 380px; height: 380px; animation: ringPulse 8s ease-in-out infinite; }
        .hero-ring:nth-child(2) { width: 560px; height: 560px; animation: ringPulse 8s ease-in-out infinite; animation-delay: -3s; }
        @keyframes ringPulse { 0%,100% { opacity: .6; transform: scale(.95); } 50% { opacity: .15; transform: scale(1.05); } }

        .page-hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(0,194,255,.1); border: 1px solid rgba(0,194,255,.3);
            color: var(--accent); font-size: .75rem; font-weight: 700;
            letter-spacing: .1em; text-transform: uppercase;
            padding: 5px 16px; border-radius: 50px; margin-bottom: 20px;
            position: relative;
        }
        .page-hero h1 {
            font-family: var(--font-display);
            font-size: clamp(1.9rem, 4.5vw, 3rem);
            font-weight: 800; line-height: 1.1; margin-bottom: 14px;
            position: relative;
        }
        .page-hero h1 em {
            font-style: normal;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .page-hero p {
            color: var(--grey-300); font-size: 1rem; font-weight: 300; position: relative;
        }

        /* feature pills */
        .hero-pills {
            display: flex; align-items: center; justify-content: center;
            gap: 10px; flex-wrap: wrap; margin-top: 24px; position: relative;
        }
        .hero-pill {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1);
            color: var(--grey-300); font-size: .78rem; font-weight: 500;
            padding: 6px 14px; border-radius: 50px;
        }
        .hero-pill i { color: var(--accent); font-size: .72rem; }

        /* ── Alert ── */
        .alert-success {
            background: rgba(0,194,255,.1); border: 1px solid rgba(0,194,255,.3);
            color: var(--accent); padding: 14px 20px; border-radius: var(--radius-sm);
            font-size: .9rem; font-weight: 500; margin: 32px auto;
            width: min(1200px, 92vw);
        }

        /* ── Lavages Section ── */
        .lavages-section { padding: 56px 0 96px; }

        .lavages-list {
            width: min(1200px, 92vw); margin-inline: auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 28px;
        }

        .no-results {
            grid-column: 1/-1; text-align: center; padding: 80px 20px;
            color: var(--grey-500); font-size: .95rem;
        }

        /* ── Card Lavage ── */
        .card-lavage {
            background: var(--card-bg); border: 1px solid var(--card-border);
            border-radius: var(--radius-md); overflow: hidden;
            display: flex; flex-direction: column;
            transition: transform var(--ease), box-shadow var(--ease), border-color var(--ease);
            animation: fadeUp .55s ease both;
        }
        .card-lavage:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-card);
            border-color: rgba(0,194,255,.35);
        }
        .card-lavage:nth-child(1) { animation-delay: .05s; }
        .card-lavage:nth-child(2) { animation-delay: .10s; }
        .card-lavage:nth-child(3) { animation-delay: .15s; }
        .card-lavage:nth-child(4) { animation-delay: .20s; }
        .card-lavage:nth-child(5) { animation-delay: .25s; }
        .card-lavage:nth-child(6) { animation-delay: .30s; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Photo */
        .card-photo { position: relative; height: 200px; overflow: hidden; }
        .card-photo img {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(.82);
            transition: transform .5s ease, filter .5s ease;
        }
        .card-lavage:hover .card-photo img { transform: scale(1.06); filter: brightness(1); }

        .card-type-badge {
            position: absolute; top: 14px; left: 14px;
            background: rgba(5,13,26,.75); backdrop-filter: blur(6px);
            border: 1px solid rgba(0,194,255,.3); color: var(--accent);
            font-size: .68rem; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; padding: 4px 10px; border-radius: 50px;
        }

        /* Body */
        .card-body { padding: 22px 22px 0; flex: 1; }
        .card-body h3 {
            font-family: var(--font-display); font-size: 1.1rem; font-weight: 700;
            margin-bottom: 8px; transition: color var(--ease);
        }
        .card-body h3 a:hover { color: var(--accent); }

        .card-phone {
            display: flex; align-items: center; gap: 8px;
            color: var(--grey-500); font-size: .82rem; margin-bottom: 18px;
        }
        .card-phone i { color: var(--accent); font-size: .75rem; }

        /* Packs */
        .packs-label {
            font-size: .7rem; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--grey-500); margin-bottom: 10px;
        }
        .packs-list { display: flex; flex-direction: column; gap: 8px; margin-bottom: 4px; }
        .pack-item {
            display: flex; align-items: center; justify-content: space-between;
            background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.07);
            border-radius: var(--radius-sm); padding: 10px 14px;
            transition: border-color var(--ease), background var(--ease);
        }
        .pack-item:hover { border-color: rgba(0,194,255,.25); background: rgba(0,194,255,.05); }
        .pack-name  { font-size: .88rem; font-weight: 500; color: var(--grey-300); }
        .pack-price { font-size: .9rem; font-weight: 700; color: var(--accent); white-space: nowrap; }

        /* Footer card */
        .card-footer {
            padding: 16px 22px 22px;
            border-top: 1px solid rgba(255,255,255,.05); margin-top: 16px;
        }

        /* Buttons */
        .btn-primary {
            width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 13px 20px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: var(--blue-900); font-family: var(--font-body);
            font-size: .9rem; font-weight: 700;
            border: none; border-radius: 50px; cursor: pointer;
            box-shadow: 0 4px 18px rgba(0,194,255,.25);
            transition: transform var(--ease), box-shadow var(--ease);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,194,255,.45); }
        .btn-primary:active { transform: scale(.98); }

        .btn-login {
            width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px 20px; background: transparent;
            border: 1px solid rgba(255,255,255,.2); color: var(--grey-300);
            font-family: var(--font-body); font-size: .88rem; font-weight: 600;
            border-radius: 50px; cursor: pointer;
            transition: background var(--ease), border-color var(--ease), color var(--ease);
        }
        .btn-login:hover { background: rgba(255,255,255,.07); border-color: rgba(255,255,255,.4); color: var(--white); }

        /* ── Modal ── */
        .modal {
            position: fixed; inset: 0;
            background: rgba(5,13,26,.85); backdrop-filter: blur(12px);
            z-index: 200; display: none;
            align-items: center; justify-content: center; padding: 20px;
        }
        .modal.open { display: flex; animation: fadeIn .25s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .modal-box {
            background: var(--blue-800); border: 1px solid rgba(0,194,255,.2);
            border-radius: var(--radius-lg); padding: 40px;
            width: min(480px, 100%); position: relative;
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
            width: 52px; height: 52px;
            background: rgba(0,194,255,.12); border: 1px solid rgba(0,194,255,.3);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            color: var(--accent); font-size: 1.3rem; flex-shrink: 0;
        }
        .modal-header h3 { font-family: var(--font-display); font-size: 1.2rem; font-weight: 800; margin-bottom: 2px; }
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

        .btn-confirm {
            width: 100%; margin-top: 8px;
            padding: 14px; background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: var(--blue-900); font-family: var(--font-body);
            font-size: .95rem; font-weight: 700; border: none; border-radius: 50px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 4px 20px rgba(0,194,255,.3);
            transition: transform var(--ease), box-shadow var(--ease);
        }
        .btn-confirm:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(0,194,255,.5); }

        /* ── Footer ── */
        footer {
            background: var(--blue-800); border-top: 1px solid rgba(255,255,255,.06);
            padding: 32px 0; text-align: center;
            font-size: .82rem; color: var(--grey-700);
        }

        /* ── Responsive ── */
        @media (max-width: 680px) {
            .nav-links { display: none; flex-direction: column; position: absolute; top: var(--nav-h); left: 0; right: 0; background: var(--blue-800); padding: 20px; gap: 4px; border-bottom: 1px solid rgba(255,255,255,.08); }
            .nav-links.open { display: flex; }
            .nav-toggle { display: flex; }
            .lavages-list { grid-template-columns: 1fr; }
            .modal-box { padding: 28px 20px; }
            .hero-truck { display: none; }
        }
    </style>
</head>

<body>

    {{-- ── HEADER ──────────────────────────────────── --}}
    <header>
        <nav>
            <a href="{{ route('home') }}" class="logo">
                <i class="fas fa-car"></i>
                Wash<span>Car</span>
            </a>

            <ul class="nav-links" id="nav-links">
                <li><a href="{{ route('home') }}">Accueil</a></li>
                <li class="active"><a href="{{ route('lavage-mobile') }}">Mobile</a></li>
                <li><a href="{{ route('lavage-local') }}">Local</a></li>
                <button class="btn btn-primary" onclick="openModel('login')">Connexion</button>
                
            </ul>

            <button class="nav-toggle" id="nav-toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </nav>
    </header>

    <main>

        {{-- ── PAGE HERO ────────────────────────────── --}}
        <section class="page-hero">
            <div class="hero-rings">
                <div class="hero-ring"></div>
                <div class="hero-ring"></div>
            </div>
            <div class="hero-truck"><i class="fas fa-truck"></i></div>

            <div class="page-hero-badge">
                <i class="fas fa-truck"></i>
                Service à domicile
            </div>
            <h1>Lavage Mobile —<br><em>À Domicile ou au Bureau</em></h1>
            <p>Un professionnel se déplace chez vous. Réservez en quelques clics.</p>

            <div class="hero-pills">
                <span class="hero-pill"><i class="fas fa-leaf"></i> Sans eau</span>
                <span class="hero-pill"><i class="fas fa-home"></i> À domicile</span>
                <span class="hero-pill"><i class="fas fa-clock"></i> Rapide &amp; efficace</span>
                <span class="hero-pill"><i class="fas fa-shield-alt"></i> Professionnels vérifiés</span>
            </div>
        </section>

        {{-- ── Flash ──────────────────────────────── --}}
        @if (session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        {{-- ── LAVAGE CARDS ─────────────────────────── --}}
        <section class="lavages-section">
            <div class="lavages-list">

                @forelse ($lavages as $lavage)

                    <div class="card-lavage">

                        <div class="card-photo">
                            <img src="{{ asset('storage/' . $lavage->photo) }}" alt="{{ $lavage->name }}">
                            <span class="card-type-badge">Mobile</span>
                        </div>

                        <div class="card-body">
                            <h3>
                                <a href="{{ route('lavage.details', $lavage->id) }}">
                                    {{ $lavage->name }}
                                </a>
                            </h3>

                            <p class="card-phone">
                                <i class="fas fa-phone"></i>
                                {{ $lavage->telephone ?? '—' }}
                            </p>

                            <p class="packs-label">Formules disponibles</p>
                            <div class="packs-list">
                                @foreach ($lavage->packs as $pack)
                                    <div class="pack-item">
                                        <span class="pack-name">{{ $pack->name }}</span>
                                        <span class="pack-price">{{ $pack->price }} DH</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="card-footer">
                            @auth
                                @if (Auth::id() !== $lavage->user_id)
                                    <button class="btn-primary"
                                        onclick="openModal({{ $lavage->id }}, {{ json_encode($lavage->packs) }})">
                                        <i class="fas fa-calendar-check"></i> Réserver
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn-login">
                                    <i class="fas fa-lock"></i> Se connecter pour réserver
                                </a>
                            @endauth
                        </div>

                    </div>

                @empty
                    <p class="no-results">
                        <i class="fas fa-truck" style="color:rgba(0,194,255,.3); font-size:2.5rem; display:block; margin-bottom:12px;"></i>
                        Aucun lavage mobile disponible pour le moment.
                    </p>
                @endforelse

            </div>
        </section>

    </main>

    {{-- ── FOOTER ──────────────────────────────────── --}}
    <footer>
        <p>© 2026 WashCar — Tous droits réservés.</p>
    </footer>

    {{-- ── RESERVATION MODAL ────────────────────────── --}}
    <div id="reservationModal" class="modal" role="dialog" aria-modal="true" aria-label="Réservation">
        <div class="modal-box">

            <button class="modal-close-btn" onclick="closeModal()" aria-label="Fermer">
                <i class="fas fa-times"></i>
            </button>

            <div class="modal-header">
                <div class="modal-icon"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <h3>Réservation</h3>
                    <p>Choisissez votre formule et votre créneau</p>
                </div>
            </div>

            <form method="POST" action="{{ route('reservation.store') }}" class="modal-form">
                @csrf
                <input type="hidden" name="lavage_id" id="modalLavageId">

                <div>
                    <label for="modalPacks">Formule</label>
                    <select name="pack_id" id="modalPacks" required>
                        <option value="" disabled selected>— Choisir une formule —</option>
                    </select>
                </div>

                <div>
                    <label for="resDate">Date</label>
                    <input type="date" id="resDate" name="date" min="{{ date('Y-m-d') }}" required>
                </div>

                <div>
                    <label for="resTime">Heure</label>
                    <input type="time" id="resTime" name="time" required>
                </div>

                <button type="submit" class="btn-confirm">
                    <i class="fas fa-check-circle"></i> Confirmer la réservation
                </button>
            </form>

        </div>
    </div>

    <script>
        // Mobile nav
        document.getElementById('nav-toggle').addEventListener('click', () => {
            document.getElementById('nav-links').classList.toggle('open');
        });

        // Modal
        function openModal(lavageId, packs) {
            document.getElementById('modalLavageId').value = lavageId;

            const select = document.getElementById('modalPacks');
            select.innerHTML = '<option value="" disabled selected>— Choisir une formule —</option>';

            packs.forEach(function (pack) {
                const opt = document.createElement('option');
                opt.value       = pack.id;
                opt.textContent = pack.name + ' — ' + pack.price + ' DH';
                select.appendChild(opt);
            });

            const modal = document.getElementById('reservationModal');
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('reservationModal').classList.remove('open');
            document.body.style.overflow = '';
        }

        // Close on backdrop click
        document.getElementById('reservationModal').addEventListener('click', function (e) {
            if (e.target === this) closeModal();
        });

        // Close on Escape
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
    </script>

</body>
</html>