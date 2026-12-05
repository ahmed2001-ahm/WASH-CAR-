<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — WashCar</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="layout">

    {{-- ── SIDEBAR ──────────────────────────────────── --}}
    <aside class="sidebar">
        <h2>🚗 WashCar</h2>
        <ul>
            <li><a href="{{ route('dashboard') }}">🏠 Dashboard</a></li>
            <li><a href="{{ route('home') }}">🚗 Accueil</a></li>
            <li><a href="{{ route('reservations') }}">📅 Réservations</a></li>
            <li><a href="{{ route('profil') }}">👤 Profil</a></li>
            <li>
                <span class="sidebar-username">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Déconnexion</button>
                </form>
            </li>
        </ul>
    </aside>

    {{-- ── MAIN ─────────────────────────────────────── --}}
    <main class="main">

        {{-- Topbar --}}
        <div class="topbar">
            <h2>Dashboard de {{ Auth::user()->name }}</h2>
        </div>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- ── STAT CARDS ──────────────────────────── --}}
        <div class="cards">
            <div class="card">
                <h3>Réservations</h3>
                <p>{{ $reservations->count() }}</p>
            </div>
            <div class="card">
                <h3>Lavages</h3>
                <p>{{ $lavages->count() }}</p>
            </div>
            <div class="card">
                <h3>En attente</h3>
                <p>{{ $reservations->where('status', 'pending')->count() }}</p>
            </div>
            <div class="card">
                <h3>Acceptées</h3>
                <p>{{ $reservations->where('status', 'accepted')->count() }}</p>
            </div>
        </div>

        {{-- ── CHART ───────────────────────────────── --}}
        <div class="chart-box">
            <canvas id="reservationsChart"></canvas>
        </div>

    </main>
</div>

<script>
new Chart(document.getElementById('reservationsChart'), {
    type: 'doughnut',
    data: {
        labels: ['En attente', 'Acceptées', 'Refusées'],
        datasets: [{
            data: [
                {{ $reservations->where('status', 'pending')->count() }},
                {{ $reservations->where('status', 'accepted')->count() }},
                {{ $reservations->where('status', 'refused')->count() }}
            ],
            backgroundColor: ['#f59e0b', '#22c55e', '#ef4444'],
        }]
    },
    options: {
        plugins: {
            legend: { labels: { color: '#fff' } }
        }
    }
});
</script>

</body>
</html>