<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>WashCar – Le meilleur service de lavage auto</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  /* ============================================================
     DESIGN TOKENS — WashCar unified dark system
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
    /* legacy aliases kept for JS compatibility */
    --blue: var(--accent-2);
    --star: #f5c842;
  }

  /* ── Reset ── */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html  { scroll-behavior: smooth; }
  body  { font-family: var(--font-body); background: var(--blue-900); color: var(--white); line-height: 1.6; overflow-x: hidden; }
  img   { max-width: 100%; display: block; }
  a     { text-decoration: none; color: inherit; }
  ul    { list-style: none; }

  /* noise overlay */
  body::before {
    content: ''; position: fixed; inset: 0; pointer-events: none; z-index: 999; opacity: .35;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  }

  /* ============================================================
     NAVIGATION
  ============================================================ */
  nav {
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 min(48px, 5vw); height: var(--nav-h);
    background: rgba(5,13,26,.92); backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(0,194,255,.12);
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
  }
  .nav-logo {
    display: flex; align-items: center; gap: 10px;
    font-family: var(--font-display); font-weight: 800; font-size: 1.5rem;
  }
  .nav-logo .logo { display: flex; align-items: center; gap: 10px; }
  .nav-logo i {
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  }
  .nav-logo span, .logo span { color: var(--accent); }

  .nav-links { display: flex; gap: 4px; font-size: .875rem; font-weight: 500; }
  .nav-links a {
    color: var(--grey-300); padding: 6px 14px; border-radius: 50px;
    transition: color var(--ease), background var(--ease);
  }
  .nav-links a:hover { color: var(--white); background: rgba(255,255,255,.07); }

  .nav-right { display: flex; align-items: center; gap: 10px; }
  .nav-location {
    display: flex; align-items: center; gap: 6px;
    font-size: .82rem; color: var(--grey-500); cursor: pointer;
    padding: 6px 12px; border-radius: 50px;
    border: 1px solid rgba(255,255,255,.1);
    transition: border-color var(--ease), color var(--ease);
  }
  .nav-location:hover { border-color: rgba(0,194,255,.3); color: var(--grey-300); }
  .nav-location svg { color: var(--accent); }

  /* ── Buttons ── */
  .btn {
    padding: 9px 20px; border-radius: 50px;
    font-family: var(--font-body); font-size: .875rem; font-weight: 600;
    cursor: pointer; border: none;
    display: inline-flex; align-items: center; gap: 6px;
    transition: transform var(--ease), box-shadow var(--ease), opacity var(--ease);
  }
  .btn:hover { transform: translateY(-2px); }
  .btn-primary {
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: var(--blue-900);
    box-shadow: 0 4px 18px rgba(0,194,255,.3);
  }
  .btn-primary:hover { box-shadow: 0 8px 28px rgba(0,194,255,.5); }
  .btn-primary:active { transform: scale(.97); }
  .btn-outline {
    background: transparent; color: var(--grey-300);
    border: 1px solid rgba(255,255,255,.2);
  }
  .btn-outline:hover { background: rgba(255,255,255,.07); border-color: rgba(255,255,255,.4); color: var(--white); }
  .btn-secondary {
    background: rgba(255,255,255,.06); color: var(--grey-300);
    border: 1px solid rgba(255,255,255,.12);
    padding: 9px 20px; border-radius: 50px; font-size: .875rem;
    font-weight: 600; cursor: pointer;
    transition: background var(--ease), color var(--ease);
  }
  .btn-secondary:hover { background: rgba(255,255,255,.12); color: var(--white); }

  /* ============================================================
     HERO
  ============================================================ */
  .hero {
    display: grid; grid-template-columns: 1fr 1fr;
    align-items: center; min-height: calc(100vh - var(--nav-h));
    padding: calc(var(--nav-h) + 48px) min(48px,5vw) 0;
    gap: 40px; position: relative; overflow: hidden;
    background:
      radial-gradient(ellipse 70% 60% at 30% 40%, rgba(0,119,255,.2) 0%, transparent 65%),
      radial-gradient(ellipse 50% 40% at 80% 70%, rgba(0,194,255,.1) 0%, transparent 60%),
      var(--blue-800);
  }

  /* decorative rings */
  .hero::before, .hero::after {
    content: ''; position: absolute; border-radius: 50%;
    border: 1px solid rgba(0,194,255,.07);
    animation: ringExpand 12s linear infinite;
    pointer-events: none;
  }
  .hero::before { width: 700px; height: 700px; right: -150px; top: 50%; transform: translateY(-50%); animation-delay: 0s; }
  .hero::after  { width: 1000px; height: 1000px; right: -300px; top: 50%; transform: translateY(-50%); animation-delay: -5s; }
  @keyframes ringExpand { 0% { opacity: .5; scale: .9; } 100% { opacity: 0; scale: 1.15; } }

  .hero-text { max-width: 480px; position: relative; z-index: 2; animation: fadeUp .9s ease both; }
  @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }

  .hero-badge {
    font-size: .72rem; font-weight: 700; letter-spacing: .1em;
    color: var(--accent); text-transform: uppercase; margin-bottom: 18px;
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(0,194,255,.1); border: 1px solid rgba(0,194,255,.3);
    padding: 5px 14px; border-radius: 50px;
  }
  .hero-title {
    font-family: var(--font-display); font-size: clamp(2rem, 4.5vw, 3rem);
    font-weight: 800; line-height: 1.1; color: var(--white); margin-bottom: 8px;
  }
  .hero-title span {
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  }
  .hero-sub { font-size: .95rem; color: var(--grey-300); margin: 14px 0 28px; line-height: 1.65; font-weight: 300; }
  .hero-btns { display: flex; gap: 12px; }

  .hero-car { display: flex; align-items: flex-end; justify-content: center; position: relative; z-index: 2; }
  .hero-car-placeholder {
    width: 100%; max-width: 480px; height: 260px;
    background: rgba(0,194,255,.06); border: 1px solid rgba(0,194,255,.12);
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
    display: flex; align-items: center; justify-content: center; overflow: hidden;
  }
  .hero-car-placeholder img { width: 100%; height: 100%; object-fit: cover; filter: brightness(.9); }

  /* ============================================================
     MAIN GRID
  ============================================================ */
  .main-grid {
    display: grid; grid-template-columns: 1fr 340px;
    gap: 28px;
    padding: 48px min(48px,5vw);
    max-width: 1200px; margin: 0 auto;
  }

  /* ── Section titles ── */
  .section-title {
    font-family: var(--font-display); font-size: 1rem; font-weight: 800;
    letter-spacing: .06em; text-transform: uppercase; color: var(--accent);
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 20px;
  }
  .section-title::after { content: ''; flex: 1; height: 1px; background: rgba(0,194,255,.15); }

  /* ============================================================
     SERVICE CARDS
  ============================================================ */
  .services-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 36px; }
  .service-card {
    background: var(--card-bg); border: 1px solid var(--card-border);
    border-radius: var(--radius-md); padding: 28px 24px;
    transition: transform var(--ease), box-shadow var(--ease), border-color var(--ease);
    animation: fadeUp .55s ease both;
  }
  .service-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-card); border-color: rgba(0,194,255,.35); }
  .service-card-icon {
    width: 52px; height: 52px; border-radius: var(--radius-sm);
    background: rgba(0,194,255,.1); border: 1px solid rgba(0,194,255,.2);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 18px; overflow: hidden;
  }
  .service-card-icon img { width: 52px; height: 52px; object-fit: cover; border-radius: 8px; }
  .service-card h3 { font-family: var(--font-display); font-size: 1rem; font-weight: 800; margin-bottom: 8px; }
  .service-card p  { font-size: .85rem; color: var(--grey-500); line-height: 1.55; margin-bottom: 18px; }
  .service-link { display: inline-block; }

  /* ============================================================
     PROS GRID — card-lavage design
  ============================================================ */
  .pros-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px; margin-bottom: 24px;
  }
  .pros-cta { text-align: center; margin-top: 8px; }

  /* ── card-lavage ── */
  .card-lavage {
    background: var(--card-bg); border: 1px solid var(--card-border);
    border-radius: var(--radius-md); overflow: hidden;
    display: flex; flex-direction: column;
    transition: transform var(--ease), box-shadow var(--ease), border-color var(--ease);
    animation: fadeUp .55s ease both;
  }
  .card-lavage:nth-child(1) { animation-delay: .05s; }
  .card-lavage:nth-child(2) { animation-delay: .12s; }
  .card-lavage:nth-child(3) { animation-delay: .20s; }
  .card-lavage:hover { transform: translateY(-6px); box-shadow: var(--shadow-card); border-color: rgba(0,194,255,.35); }

  .card-photo { position: relative; height: 180px; overflow: hidden; }
  .card-photo img {
    width: 100%; height: 100%; object-fit: cover;
    filter: brightness(.82);
    transition: transform .5s ease, filter .5s ease;
  }
  .card-lavage:hover .card-photo img { transform: scale(1.06); filter: brightness(1); }

  .card-type-badge {
    position: absolute; top: 12px; left: 12px;
    background: rgba(5,13,26,.75); backdrop-filter: blur(6px);
    border: 1px solid rgba(0,194,255,.3); color: var(--accent);
    font-size: .66rem; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; padding: 3px 10px; border-radius: 50px;
    z-index: 2;
  }

  /* overlay "Voir détail" au hover photo */
  .card-photo-overlay {
    position: absolute; inset: 0;
    background: rgba(0,194,255,.18);
    display: flex; align-items: center; justify-content: center;
    gap: 8px; color: var(--white);
    font-family: var(--font-display); font-size: .88rem; font-weight: 700;
    letter-spacing: .04em; text-transform: uppercase;
    opacity: 0; transition: opacity var(--ease);
    z-index: 1;
  }
  a.card-photo:hover .card-photo-overlay { opacity: 1; }
  a.card-photo { display: block; cursor: pointer; text-decoration: none; }

  .card-body { padding: 18px 18px 0; flex: 1; }
  .card-body h3 { font-family: var(--font-display); font-size: 1rem; font-weight: 700; margin-bottom: 6px; }
  .card-body h3 a { transition: color var(--ease); }
  .card-body h3 a:hover { color: var(--accent); }

  .card-phone {
    display: flex; align-items: center; gap: 7px;
    color: var(--grey-500); font-size: .8rem; margin-bottom: 14px;
  }
  .card-phone i { color: var(--accent); font-size: .72rem; }

  .packs-label {
    font-size: .68rem; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; color: var(--grey-500); margin-bottom: 8px;
  }
  .packs-list { display: flex; flex-direction: column; gap: 7px; }
  .pack-item {
    display: flex; align-items: center; justify-content: space-between;
    background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.07);
    border-radius: var(--radius-sm); padding: 9px 12px;
    transition: border-color var(--ease), background var(--ease);
  }
  .pack-item:hover { border-color: rgba(0,194,255,.25); background: rgba(0,194,255,.05); }
  .pack-name  { font-size: .85rem; font-weight: 500; color: var(--grey-300); }
  .pack-price { font-size: .88rem; font-weight: 700; color: var(--accent); white-space: nowrap; }

  .card-footer {
    padding: 14px 18px 18px;
    border-top: 1px solid rgba(255,255,255,.05); margin-top: 14px;
  }
  .btn-reserver {
    width: 100%;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 12px 18px;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: var(--blue-900); font-family: var(--font-body);
    font-size: .88rem; font-weight: 700;
    border: none; border-radius: 50px; cursor: pointer;
    box-shadow: 0 4px 18px rgba(0,194,255,.25);
    transition: transform var(--ease), box-shadow var(--ease);
  }
  .btn-reserver:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,194,255,.45); }
  .btn-reserver:active { transform: scale(.97); }

  .btn-login-card {
    width: 100%;
    display: flex; align-items: center; justify-content: center; gap: 7px;
    padding: 11px 18px;
    background: transparent; border: 1px solid rgba(255,255,255,.18);
    color: var(--grey-300); font-family: var(--font-body);
    font-size: .85rem; font-weight: 600; border-radius: 50px;
    transition: background var(--ease), border-color var(--ease), color var(--ease);
  }
  .btn-login-card:hover { background: rgba(255,255,255,.07); border-color: rgba(255,255,255,.4); color: var(--white); }

  /* bouton Explorer — outline accent */
  .btn-explorer {
    width: 100%;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 12px 18px;
    background: transparent;
    border: 1px solid rgba(0,194,255,.4);
    color: var(--accent);
    font-family: var(--font-body); font-size: .88rem; font-weight: 700;
    border-radius: 50px; cursor: pointer; text-decoration: none;
    transition: background var(--ease), box-shadow var(--ease), color var(--ease);
  }
  .btn-explorer:hover {
    background: rgba(0,194,255,.1);
    box-shadow: 0 0 20px rgba(0,194,255,.2);
    color: var(--white);
  }

  .btn-blue-outline {
    background: transparent; color: var(--accent);
    border: 1px solid rgba(0,194,255,.4);
    border-radius: 50px; padding: 10px 24px;
    font-family: var(--font-body); font-size: .88rem; font-weight: 600; cursor: pointer;
    transition: background var(--ease), color var(--ease), box-shadow var(--ease);
  }
  .btn-blue-outline:hover { background: rgba(0,194,255,.1); box-shadow: 0 0 20px rgba(0,194,255,.2); }

  /* ============================================================
     CONTACT
  ============================================================ */
  .contact { padding: 48px min(48px,5vw); background: var(--blue-800); border-radius: var(--radius-md); margin-bottom: 0; }
  .contact h2 {
    font-family: var(--font-display); font-size: 1.6rem; font-weight: 800;
    color: var(--white); margin-bottom: 24px; text-align: left;
  }
  .contact h2::after { display: none; }
  .contact-form { display: grid; gap: 14px; max-width: 520px; }
  .contact-form input,
  .contact-form textarea {
    width: 100%; padding: 13px 16px;
    background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1);
    border-radius: var(--radius-sm); color: var(--white);
    font-family: var(--font-body); font-size: .92rem; outline: none;
    transition: border-color var(--ease), box-shadow var(--ease);
  }
  .contact-form input:focus,
  .contact-form textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,194,255,.12); }
  .contact-form input::placeholder,
  .contact-form textarea::placeholder { color: var(--grey-700); }
  .contact-form textarea { min-height: 140px; resize: vertical; }
  .contact-form .btn-primary {
    width: 100%; padding: 13px;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: var(--blue-900); border: none; border-radius: 50px;
    font-family: var(--font-body); font-size: .95rem; font-weight: 700;
    cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
    box-shadow: 0 4px 20px rgba(0,194,255,.3);
    transition: transform var(--ease), box-shadow var(--ease);
  }
  .contact-form .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,194,255,.5); }

  /* ============================================================
     SIDEBAR — BLOG
  ============================================================ */
  .sidebar { display: flex; flex-direction: column; gap: 0; }
  .blog-card {
    background: var(--card-bg); border: 1px solid var(--card-border);
    border-radius: var(--radius-md); padding: 24px;
  }
  .blog-item {
    display: flex; gap: 14px; padding: 14px 0;
    border-bottom: 1px solid rgba(255,255,255,.06);
    transition: opacity var(--ease);
  }
  .blog-item:last-of-type { border-bottom: none; }
  .blog-item:hover { opacity: .85; }
  .blog-thumb {
    width: 68px; height: 52px; border-radius: var(--radius-sm);
    flex-shrink: 0; overflow: hidden;
    border: 1px solid rgba(255,255,255,.07);
  }
  .blog-thumb img { width: 68px; height: 52px; object-fit: cover; border-radius: var(--radius-sm); display: block; filter: brightness(.85); }
  .blog-meta h4 { font-size: .84rem; font-weight: 600; margin-bottom: 6px; line-height: 1.4; color: var(--grey-300); }
  .blog-link { font-size: .78rem; color: var(--accent); font-weight: 600; }
  .blog-link:hover { text-decoration: underline; }
  .blog-cta { margin-top: 16px; text-align: center; }

  /* ============================================================
     MODAL — LOGIN / REGISTER
  ============================================================ */
  .modal-overlay {
    position: fixed; inset: 0;
    background: rgba(5,13,26,.85); backdrop-filter: blur(12px);
    z-index: 200; display: flex; align-items: flex-start; justify-content: flex-end;
    padding: calc(var(--nav-h) + 12px) min(48px,5vw) 0;
    opacity: 0; pointer-events: none;
    transition: opacity .25s ease;
  }
  .modal-overlay.active { opacity: 1; pointer-events: all; }
  .modal {
    background: var(--blue-800); border: 1px solid rgba(0,194,255,.2);
    border-radius: var(--radius-lg);
    box-shadow: 0 24px 80px rgba(0,0,0,.5), var(--shadow-glow);
    padding: 32px; width: 360px;
    transform: translateY(-16px);
    transition: transform .3s cubic-bezier(.4,0,.2,1);
  }
  .modal-overlay.active .modal { transform: translateY(0); }

  .modal-close {
    position: absolute; top: 16px; right: 16px;
    background: rgba(255,255,255,.07); border: none; color: var(--grey-300);
    width: 30px; height: 30px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: .9rem;
    transition: background var(--ease), color var(--ease);
  }
  .modal-close:hover { background: rgba(255,255,255,.14); color: var(--white); }
  .modal-inner { position: relative; }

  .modal-tabs { display: flex; border-bottom: 1px solid rgba(255,255,255,.1); margin-bottom: 24px; }
  .modal-tab {
    flex: 1; text-align: center; padding: 10px 0;
    font-size: .88rem; font-weight: 600; cursor: pointer;
    color: var(--grey-500); border-bottom: 2px solid transparent; margin-bottom: -1px;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    transition: color var(--ease), border-color var(--ease);
  }
  .modal-tab.active { color: var(--accent); border-bottom-color: var(--accent); }

  .form-group { margin-bottom: 14px; }
  .form-group label {
    font-size: .75rem; font-weight: 600; display: block; margin-bottom: 6px;
    letter-spacing: .05em; text-transform: uppercase; color: var(--grey-300);
  }
  .form-group input,
  .form-group select {
    width: 100%; padding: 11px 14px;
    background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.1);
    border-radius: var(--radius-sm); font-size: .88rem; outline: none;
    font-family: var(--font-body); color: var(--white);
    transition: border-color var(--ease), box-shadow var(--ease);
  }
  .form-group input:focus,
  .form-group select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,194,255,.12); }
  .form-group input::placeholder { color: var(--grey-700); }
  .form-group select option { background: var(--blue-800); }

  .pass-wrap { position: relative; }
  .pass-wrap input { padding-right: 40px; }
  .pass-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--grey-500); font-size: 1rem; transition: color var(--ease); }
  .pass-toggle:hover { color: var(--accent); }

  .form-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; font-size: .8rem; }
  .form-check { display: flex; align-items: center; gap: 6px; cursor: pointer; color: var(--grey-500); }
  .form-check input { width: auto; accent-color: var(--accent); }
  .forgot-link { color: var(--accent); font-weight: 600; font-size: .8rem; }
  .forgot-link:hover { text-decoration: underline; }

  .btn-login {
    width: 100%; padding: 13px;
    background: linear-gradient(135deg, var(--accent), var(--accent-2));
    color: var(--blue-900); border: none; border-radius: 50px;
    font-family: var(--font-body); font-size: .95rem; font-weight: 700;
    cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
    box-shadow: 0 4px 20px rgba(0,194,255,.3);
    transition: transform var(--ease), box-shadow var(--ease);
  }
  .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,194,255,.5); }

  .modal-signup-link { text-align: center; margin-top: 14px; font-size: .82rem; color: var(--grey-500); }
  .modal-signup-link a { color: var(--accent); font-weight: 600; }
  .modal-signup-link a:hover { text-decoration: underline; }

  /* register / login panel toggling */
  .register-panel { display: none; }
  .register-panel.active { display: block; }
  .login-panel { display: block; }
  .login-panel.hidden { display: none; }

  /* ── Alerts ── */
  .alert { padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 16px; font-size: .88rem; display: flex; align-items: flex-start; gap: 8px; }
  .alert-error { background: rgba(255,80,80,.1); border: 1px solid rgba(255,80,80,.3); color: #ff8080; }

  /* ============================================================
     FOOTER
  ============================================================ */
  footer {
    background: var(--blue-800); border-top: 1px solid rgba(255,255,255,.06);
    padding-top: 48px;
  }
  .footer-content {
    display: grid; grid-template-columns: repeat(3, minmax(180px, 1fr));
    gap: 32px; max-width: 1200px; margin: 0 auto;
    padding: 0 min(48px,5vw) 40px;
  }
  .footer-section h4 {
    font-family: var(--font-display); font-size: .95rem; font-weight: 700;
    margin-bottom: 14px; color: var(--white);
  }
  .footer-section p,
  .footer-section li { color: var(--grey-500); font-size: .88rem; line-height: 1.8; }
  .footer-section ul { list-style: none; padding: 0; }
  .footer-section li { margin-bottom: 6px; }
  .footer-section a { color: var(--grey-500); transition: color var(--ease); }
  .footer-section a:hover { color: var(--accent); }
  .footer-section i { color: var(--accent); margin-right: 4px; font-size: .8rem; }
  .footer-bar {
    border-top: 1px solid rgba(255,255,255,.06);
    text-align: center; padding: 20px;
    font-size: .78rem; color: var(--grey-700);
  }

  /* ============================================================
     RESPONSIVE
  ============================================================ */
  @media (max-width: 900px) {
    nav { padding: 0 20px; }
    .nav-links { display: none; }
    .hero { grid-template-columns: 1fr; padding: calc(var(--nav-h) + 32px) 20px 0; min-height: auto; padding-bottom: 40px; }
    .hero-car { display: none; }
    .main-grid { grid-template-columns: 1fr; padding: 28px 20px; }
    .pros-grid { grid-template-columns: 1fr 1fr; }
    .modal-overlay { padding: calc(var(--nav-h) + 8px) 16px 0; justify-content: center; }
    .modal { width: 100%; max-width: 400px; }
    .contact { padding: 36px 20px; }
    .footer-content { grid-template-columns: 1fr; padding: 0 20px 32px; }
    .services-grid { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<!-- ── NAVBAR ── -->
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
  </div>
  <div class="nav-right">
    <div class="nav-location">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a7 7 0 0 1 7 7c0 5.25-7 13-7 13S5 14.25 5 9a7 7 0 0 1 7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
      Casablanca
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
    </div>
    <button class="btn btn-primary" onclick="openModal('login')">Connexion</button>
    <button class="btn btn-outline" onclick="openModal('register')">S'inscrire</button>
  </div>
</nav>

<!-- ── HERO ── -->
<section class="hero">
  <div class="hero-text">
    <p class="hero-badge">Bienvenue chez WashCar</p>
    <h1 class="hero-title">Le meilleur service<br>de lavage auto<br><span>près de chez vous</span></h1>
    <p class="hero-sub">Réservez facilement en ligne le service<br>de lavage qui vous convient.</p>
    <div class="hero-btns">
      <button class="btn btn-primary">Explorer les lavages</button>
      <button class="btn btn-secondary">Nos services</button>
    </div>
  </div>
  <div class="hero-car">
    <div class="hero-car-placeholder"><img src="slide2.jpg" alt="Voiture"/></div>
  </div>
</section>

<!-- ── MAIN CONTENT ── -->
<div class="main-grid">

  <!-- LEFT COLUMN -->
  <div>
    <!-- Service Categories -->
    <p class="section-title">Nos catégories de services</p>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-card-icon"><img src="about.jpg" alt="Lavage Mobile"/></div>
        <h3>Lavage Mobile</h3>
        <p>Service à domicile ou au bureau. Écologique et pratique.</p>
        <a href="{{ url('lavage-mobile') }}" class="service-link"><button type="submit" class="btn btn-primary">Explorer </button></a>
      </div>
      <div class="service-card">
        <div class="service-card-icon"><img src="blog1.jpg" alt="Lavage Local"/></div>
        <h3>Lavage Local</h3>
        <p>Service professionnel dans nos centres.</p>
        <a href="{{ url('lavage-local') }}" class="service-link"><button type="submit" class="btn btn-primary">Explorer </button></a>
      </div>
    </div>

    <!-- Recommended Pros -->
    <p class="section-title">Professionnels recommandés</p>
    <div class="pros-grid">

      @foreach($recommended as $lavage)
      <div class="card-lavage">

        {{-- Photo cliquable → détail --}}
        <a href="{{ route('lavage.details', $lavage->id) }}" class="card-photo">
          <img src="{{ asset('storage/' . $lavage->photo) }}" alt="{{ $lavage->name }}">
          <span class="card-type-badge">{{ ucfirst($lavage->type ?? 'Lavage') }}</span>
          <span class="card-photo-overlay"><i class="fas fa-eye"></i> Voir détail</span>
        </a>

        <div class="card-body">
          {{-- Nom cliquable → détail --}}
          <h3>
            <a href="{{ route('lavage.details', $lavage->id) }}">{{ $lavage->name }}</a>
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
              {{-- Utilisateur connecté → Réserver --}}
              <button class="btn-reserver"
                onclick="openModal({{ $lavage->id }}, {{ json_encode($lavage->packs) }})">
                <i class="fas fa-calendar-check"></i> Réserver
              </button>
            @else
              {{-- Propriétaire → Explorer --}}
              <a href="{{ route('lavage.details', $lavage->id) }}" class="btn-explorer">
                <i class="fas fa-arrow-right"></i> Explorer
              </a>
            @endif
          @else
            {{-- Non connecté → Explorer (pas de lock) --}}
            <a href="{{ route('lavage.details', $lavage->id) }}" class="btn-explorer">
              <i class="fas fa-arrow-right"></i> Explorer
            </a>
          @endauth
        </div>

      </div>
      @endforeach

    </div>
    <div class="pros-cta">
      <a href="{{ url('lavage-local') }}">
        <button class="btn-blue-outline">Voir tous les lavages</button>
      </a>
    </div>
  </div>

  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="blog-card">
      <p class="section-title">Conseils &amp; Astuces</p>

      <div class="blog-item">
        <div class="blog-thumb"><img src="lava.jpg" alt="Article 1"/></div>
        <div class="blog-meta">
          <h4>Comment garder sa voiture propre ?</h4>
          <a href="#" class="blog-link">Lire plus →</a>
        </div>
      </div>

      <div class="blog-item">
        <div class="blog-thumb"><img src="slide3.jpg" alt="Article 2"/></div>
        <div class="blog-meta">
          <h4>À quelle fréquence laver votre voiture ?</h4>
          <a href="#" class="blog-link">Lire plus →</a>
        </div>
      </div>

      <div class="blog-item">
        <div class="blog-thumb"><img src="slide1.jpg" alt="Article 3"/></div>
        <div class="blog-meta">
          <h4>Lavage en hiver : conseils</h4>
          <a href="#" class="blog-link">Lire plus →</a>
        </div>
      </div>

      <div class="blog-cta">
        <button class="btn-blue-outline" style="width:100%;margin-top:4px;">Voir tous les articles</button>
      </div>
    </div>
  </div>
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

</div>

<!-- ── LOGIN/REGISTER MODAL ── -->
<div class="modal-overlay" id="modalOverlay" onclick="closeOnOverlay(event)">
    <div class="modal">
        <div class="modal-inner">

            <button class="modal-close" onclick="closeModal()">✕</button>

            {{-- Tabs --}}
            <div class="modal-tabs">

                <div class="modal-tab active" id="tabLogin" onclick="switchTab('login')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                    Connexion
                </div>

                <div class="modal-tab" id="tabRegister" onclick="switchTab('register')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
                    Inscription
                </div>

            </div>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- LOGIN --}}
            <div class="login-panel" id="loginPanel">

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="exemple@email.com"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Mot de passe</label>

                        <div class="pass-wrap">
                            <input type="password"
                                   id="passInput"
                                   name="password"
                                   placeholder="••••••••"
                                   required>

                            <button class="pass-toggle"
                                    onclick="togglePass()"
                                    type="button">
                                👁
                            </button>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-check">
                            <input type="checkbox">
                            Se souvenir de moi
                        </label>

                        <a href="#" class="forgot-link">
                            Mot de passe oublié ?
                        </a>
                    </div>

                    <button type="submit" class="btn-login">
                        Se connecter
                    </button>

                    <p class="modal-signup-link">
                        Pas encore de compte ?
                        <a href="#"
                           onclick="switchTab('register');return false;">
                            S'inscrire
                        </a>
                    </p>

                </form>

            </div>

            {{-- REGISTER --}}
            <div class="register-panel" id="registerPanel">

                <form method="POST"
                      action="{{ route('register.post') }}">

                    @csrf

                    <div class="form-group">
                        <label>Nom complet</label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Votre nom"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Téléphone</label>

                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               placeholder="+212 6 XX XX XX XX">
                    </div>

                    <div class="form-group">
                        <label>Email</label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="exemple@email.com"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Type de compte</label>

                        <select name="role" required>

                            <option value="user"
                                {{ old('role') == 'user' ? 'selected' : '' }}>
                                Client
                            </option>

                            <option value="proprietaire"
                                {{ old('role') == 'proprietaire' ? 'selected' : '' }}>
                                Propriétaire
                            </option>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Mot de passe</label>

                        <div class="pass-wrap">
                            <input type="password"
                                   name="password"
                                   placeholder="Créer un mot de passe"
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Confirmer le mot de passe</label>

                        <input type="password"
                               name="password_confirmation"
                               placeholder="••••••••"
                               required>
                    </div>

                    <button type="submit" class="btn-login">
                        Créer un compte
                    </button>

                    <p class="modal-signup-link">
                        Déjà un compte ?
                        <a href="#"
                           onclick="switchTab('login');return false;">
                            Se connecter
                        </a>
                    </p>

                </form>

            </div>

        </div>
    </div>
</div>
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
                <p><i class="fas fa-phone"></i><a href="tel:+212623456789"> +212 6 23 45 67 89</a></p>
                <p><i class="fas fa-envelope"></i><a href="mailto:carwash@gmail.com"> carwash@gmail.com</a></p>
            </div>
        </div>
    
<div class="footer-bar">© 2026 WashCar – Tous droits réservés ·  Maroc</div>
</footer>

<script>
  function openModal(tab) {
    document.getElementById('modalOverlay').classList.add('active');
    switchTab(tab || 'login');
  }
  function closeModal() {
    document.getElementById('modalOverlay').classList.remove('active');
  }
  function closeOnOverlay(e) {
    if (e.target === document.getElementById('modalOverlay')) closeModal();
  }
  function switchTab(tab) {
    const loginPanel = document.getElementById('loginPanel');
    const registerPanel = document.getElementById('registerPanel');
    const tabLogin = document.getElementById('tabLogin');
    const tabRegister = document.getElementById('tabRegister');
    if (tab === 'login') {
      loginPanel.classList.remove('hidden'); loginPanel.style.display = 'block';
      registerPanel.classList.remove('active'); registerPanel.style.display = 'none';
      tabLogin.classList.add('active'); tabRegister.classList.remove('active');
    } else {
      loginPanel.classList.add('hidden'); loginPanel.style.display = 'none';
      registerPanel.classList.add('active'); registerPanel.style.display = 'block';
      tabRegister.classList.add('active'); tabLogin.classList.remove('active');
    }
  }
  function togglePass() {
    const inp = document.getElementById('passInput');
    inp.type = inp.type === 'password' ? 'text' : 'password';
  }
  
  @if(session('login_required'))
  window.addEventListener('DOMContentLoaded', function() {
    openModal('login');
  });
  @endif
</script>
</body>
</html>