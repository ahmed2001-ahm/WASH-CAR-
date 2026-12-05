<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil — WashCar</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .hidden { display: none; }

        .lavage-card {
            background: #1e293b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        /* Slide-in edit panel */
        .panel {
            position: fixed;
            top: 0; right: -420px;
            width: 400px;
            height: 100%;
            background: #020617;
            transition: right 0.4s ease;
            z-index: 999;
            overflow-y: auto;
        }
        .panel.active { right: 0; }

        .panel-content { padding: 24px; color: white; }
        .panel-content input,
        .panel-content select { width: 100%; margin: 6px 0 14px; padding: 8px; border-radius: 6px; border: none; }

        .panel-actions { display: flex; justify-content: space-between; margin-top: 8px; }

        .btn-save   { background: #22c55e; color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; }
        .btn-cancel { background: #ef4444; color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; }
        .btn-edit   { background: #0ea5e9; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">

    <h1>👤 Profil</h1>

    {{-- Flash message --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- ── PROFIL INFO ──────────────────────────────── --}}
    <div class="card">
        <h2>Mes Informations</h2>

        {{-- Display view --}}
        <div id="profileView">
            <p><strong>Nom :</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email :</strong> {{ Auth::user()->email }}</p>
            <p><strong>Téléphone :</strong> {{ Auth::user()->phone ?? '—' }}</p>
            <button class="btn-edit" onclick="toggleProfile()">Modifier</button>
        </div>

        {{-- Edit form --}}
        <div id="profileEdit" class="hidden">
            <form method="POST" action="{{ route('profil.update') }}">
                @csrf
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}">
                </div>
                <button type="submit" class="btn-save">Enregistrer</button>
                <button type="button" class="btn-cancel" onclick="toggleProfile()">Annuler</button>
            </form>
        </div>
    </div>

    {{-- ── MES LAVAGES (propriétaires) ─────────────── --}}
    @if ($lavages->isNotEmpty())
        <h2>Mes Lavages</h2>

        @foreach ($lavages as $lavage)
            <div class="lavage-card">
                {{-- Display view --}}
                <div id="view-{{ $lavage->id }}">
                    <p><strong>{{ $lavage->name }}</strong></p>
                    <p>Type : {{ ucfirst($lavage->type) }}</p>
                    <p>Téléphone : {{ $lavage->telephone ?? '—' }}</p>
                    <p>Localisation : {{ $lavage->localisation ?? '—' }}</p>
                    <button class="btn-edit" onclick="openPanel({{ $lavage->id }}, '{{ addslashes($lavage->name) }}', '{{ $lavage->type }}', '{{ addslashes($lavage->telephone) }}', '{{ addslashes($lavage->localisation) }}')">
                        Modifier
                    </button>
                </div>
            </div>
        @endforeach
    @endif

    {{-- ── MES RÉSERVATIONS (clients) ──────────────── --}}
    <h2>Mes Réservations</h2>

    @if ($reservations->isEmpty())
        <p>Aucune réservation pour le moment.</p>
    @else
        @foreach ($reservations as $res)
            <div class="card">
                <h3>{{ $res->lavage->name }}</h3>
                <p>Pack : {{ $res->pack->name }}</p>
                <p>Date : {{ $res->date }} à {{ $res->time }}</p>
                <p>
                    Statut :
                    @if ($res->status === 'pending')
                        ⏳ En attente
                    @elseif ($res->status === 'accepted')
                        ✅ Acceptée
                    @else
                        ❌ Refusée
                    @endif
                </p>
            </div>
        @endforeach
    @endif

</div>{{-- /.container --}}

{{-- ── LAVAGE EDIT PANEL ────────────────────────── --}}
<div id="lavagePanel" class="panel">
    <div class="panel-content">
        <h2>Modifier le Lavage</h2>

        <form method="POST" action="{{ route('lavage.update') }}" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="id" id="panelId">

            <label>Nom</label>
            <input type="text" name="name" id="panelName" required>

            <label>Type</label>
            <select name="type" id="panelType">
                <option value="local">Local</option>
                <option value="mobile">Mobile</option>
            </select>

            <label>Téléphone</label>
            <input type="text" name="telephone" id="panelTel">

            <label>Localisation</label>
            <input type="text" name="localisation" id="panelLoc">

            <label>Nouvelle photo (optionnel)</label>
            <input type="file" name="photo" accept="image/*">

            <div class="panel-actions">
                <button type="submit" class="btn-save">Enregistrer</button>
                <button type="button" class="btn-cancel" onclick="closePanel()">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
    /* ── Profile toggle ──────────────────────────── */
    function toggleProfile() {
        document.getElementById('profileView').classList.toggle('hidden');
        document.getElementById('profileEdit').classList.toggle('hidden');
    }

    /* ── Lavage panel ────────────────────────────── */
    function openPanel(id, name, type, tel, loc) {
        document.getElementById('panelId').value   = id;
        document.getElementById('panelName').value  = name;
        document.getElementById('panelType').value  = type;
        document.getElementById('panelTel').value   = tel;
        document.getElementById('panelLoc').value   = loc;
        document.getElementById('lavagePanel').classList.add('active');
    }

    function closePanel() {
        document.getElementById('lavagePanel').classList.remove('active');
    }
</script>

</body>
</html>