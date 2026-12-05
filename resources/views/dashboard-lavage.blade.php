<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Propriétaire — WashCar</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="dashboard">

    {{-- ── SIDEBAR ──────────────────────────────────── --}}
    <aside class="sidebar">
        <h2 class="logo">WashCar</h2>
        <ul>
            <li><a href="{{ route('dashboard-lavage') }}">🏠 Dashboard</a></li>
            <li><a href="{{ route('profil') }}">👤 Profil</a></li>
            <li><a href="{{ route('lavage.add') }}">➕ Ajouter Lavage</a></li>
            <li>
                {{-- type="button" prevents accidental form submit; we open modal instead --}}
                <button type="button" class="sidebar-link" onclick="openLogoutModal()">
                    🚪 Déconnexion
                </button>
            </li>
        </ul>
    </aside>

    {{-- ── MAIN ─────────────────────────────────────── --}}
    <div class="main">

        {{-- Topbar --}}
        <div class="topbar">
            <h3>Dashboard</h3>
            <div class="user">{{ Auth::user()->name }}</div>
        </div>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- ── STAT CARDS ──────────────────────────── --}}
        <div class="cards">
            <div class="card">
                <h4>Total Réservations</h4>
                <p>{{ $reservations->count() }}</p>
            </div>
            <div class="card">
                <h4>En attente</h4>
                <p>{{ $reservations->where('status', 'pending')->count() }}</p>
            </div>
            <div class="card">
                <h4>Acceptées</h4>
                <p>{{ $reservations->where('status', 'accepted')->count() }}</p>
            </div>
        </div>

        {{-- ── RESERVATIONS TABLE ───────────────────── --}}
        <h2>Réservations</h2>

        @if ($reservations->isEmpty())
            <p>Aucune réservation pour le moment.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Lavage</th>
                        <th>Pack</th>
                        <th>Date &amp; Heure</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $res)
                    <tr>
                        <td>{{ $res->user->name }}</td>
                        <td>{{ $res->lavage->name }}</td>
                        <td>{{ $res->pack->name }}</td>
                        <td>{{ $res->date }} {{ $res->time }}</td>
                        <td>
                            @if ($res->status === 'pending')
                                ⏳ En attente
                            @elseif ($res->status === 'accepted')
                                ✅ Acceptée
                            @else
                                ❌ Refusée
                            @endif
                        </td>
                        <td>
                            @if ($res->status === 'pending')
                                <form method="POST" action="{{ route('reservation.accept', $res->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-accept">Accepter</button>
                                </form>
                                <form method="POST" action="{{ route('reservation.refuse', $res->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-refuse">Refuser</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    </div>
</div>

{{-- ── LOGOUT CONFIRMATION MODAL ────────────────── --}}
<div id="logoutModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:999;">
    <div style="background:#1e1e2f; padding:24px; border-radius:10px; text-align:center; color:white; width:300px;">
        <h3>Confirmation</h3>
        <p>Êtes-vous sûr de vouloir vous déconnecter ?</p>
        <div style="margin-top:16px; display:flex; justify-content:space-around;">
            <button onclick="confirmLogout()" style="background:#ef4444; color:white; padding:8px 20px; border:none; border-radius:6px; cursor:pointer;">Oui</button>
            <button onclick="closeLogoutModal()" style="background:#64748b; color:white; padding:8px 20px; border:none; border-radius:6px; cursor:pointer;">Annuler</button>
        </div>
    </div>
</div>

{{-- Single logout form, submitted programmatically --}}
<form id="logoutForm" method="POST" action="{{ route('logout') }}">
    @csrf
</form>

<script>
    function openLogoutModal()  { document.getElementById('logoutModal').style.display = 'flex'; }
    function closeLogoutModal() { document.getElementById('logoutModal').style.display = 'none'; }
    function confirmLogout()    { document.getElementById('logoutForm').submit(); }
</script>

</body>
</html>