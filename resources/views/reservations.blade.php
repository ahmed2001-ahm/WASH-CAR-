<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Réservations — WashCar</title>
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
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    <li><a href="{{ route('profil') }}">👤 Profil</a></li>
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="table-box">
                <h3>Mes Réservations</h3>

                {{-- Flash message --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($reservations->isEmpty())
                    <p>Vous n'avez aucune réservation pour le moment.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Lavage</th>
                                <th>Pack</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservations as $res)
                            <tr>
                                {{-- Use ->name (consistent with the rest of the project) --}}
                                <td>{{ $res->lavage->name ?? '—' }}</td>
                                <td>{{ $res->pack->name  ?? '—' }}</td>
                                <td>{{ $res->date }}</td>
                                <td>{{ $res->time }}</td>
                                <td>
                                    @if ($res->status === 'pending')
                                        ⏳ En attente
                                    @elseif ($res->status === 'accepted')
                                        ✅ Acceptée
                                    @else
                                        ❌ Refusée
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>
    </main>

</body>
</html>