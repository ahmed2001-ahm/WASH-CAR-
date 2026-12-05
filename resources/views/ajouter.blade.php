<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Lavage — WashCar</title>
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
                <button type="button" class="sidebar-link" onclick="openLogoutModal()">🚪 Logout</button>
            </li>
        </ul>
    </aside>

    {{-- ── MAIN ─────────────────────────────────────── --}}
    <div class="main">
        <h2>Ajouter un Lavage</h2>

        {{-- Flash success --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('lavage.store') }}"
              enctype="multipart/form-data">
            @csrf

            {{-- NOM --}}
            <div class="form-group">
                <label for="nom">Nom du lavage</label>
                <input type="text" id="nom" name="name"
                       value="{{ old('name') }}" placeholder="Ex: WashPro Casablanca" required>
            </div>

            {{-- TELEPHONE --}}
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" id="telephone" name="telephone"
                       value="{{ old('telephone') }}" placeholder="+212 6 XX XX XX XX">
            </div>

            {{-- TYPE --}}
            <div class="form-group">
                <label>Type de lavage</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="type" value="mobile"
                               {{ old('type') === 'mobile' ? 'checked' : '' }}>
                        <span>🚐 Mobile</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="type" value="local"
                               {{ old('type') === 'local' ? 'checked' : '' }}>
                        <span>🏢 Local</span>
                    </label>
                </div>
            </div>

            {{-- PHOTO PRINCIPALE --}}
            <div class="form-group">
                <label for="photo">Photo principale</label>
                <input type="file" id="photo" name="photo" accept="image/*">
            </div>

            {{-- PACKS --}}
            <div class="form-group">
                <label>Packs de service</label>
                <div id="packs">
                    <div class="pack-card">
                        <input type="text"   name="pack_name[]"  placeholder="Nom du pack (ex: Basic)">
                        <input type="number" name="pack_price[]" placeholder="Prix (DH)" min="0">
                        <textarea name="pack_desc[]" placeholder="Description du pack"></textarea>
                    </div>
                </div>
                <button type="button" class="btn-secondary" onclick="addPack()">
                    <i class="fas fa-plus"></i> Ajouter un pack
                </button>
            </div>

            {{-- GALERIE --}}
            <div class="form-group">
                <label for="galleryInput">Galerie photos</label>
                <input type="file" id="galleryInput" name="images[]" multiple accept="image/*">
                <div id="galleryPreview" class="gallery-preview"></div>
            </div>

            {{-- LOCALISATION --}}
            <div class="form-group">
                <label for="localisation">Adresse / Localisation</label>
                <input type="text" id="localisation" name="localisation"
                       value="{{ old('localisation') }}" placeholder="Ex: 12 Rue Hassan II, Casablanca">
            </div>

            {{-- CARTE GOOGLE --}}
            <div class="form-group">
                <label>Sélectionner sur la carte</label>
                <div id="map" style="width:100%; height:350px; border-radius:10px;"></div>
                <input type="hidden" id="lat" name="lat">
                <input type="hidden" id="lng" name="lng">
            </div>

            {{-- SUBMIT --}}
            <button type="submit" class="btn-primary">
                <i class="fas fa-plus-circle"></i> Ajouter le lavage
            </button>

        </form>
    </div>
</div>

{{-- ── LOGOUT MODAL ──────────────────────────────── --}}
<div id="logoutModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:999;">
    <div style="background:#1e1e2f; padding:20px; border-radius:10px; text-align:center; color:white; width:280px;">
        <h3>Confirmation</h3>
        <p>Êtes-vous sûr de vouloir vous déconnecter ?</p>
        <div style="margin-top:15px; display:flex; justify-content:space-around;">
            <button onclick="confirmLogout()" style="background:red; color:white; padding:8px 15px; border:none; border-radius:6px; cursor:pointer;">OK</button>
            <button onclick="closeLogoutModal()" style="background:gray; color:white; padding:8px 15px; border:none; border-radius:6px; cursor:pointer;">Annuler</button>
        </div>
    </div>
</div>

{{-- Hidden logout form --}}
<form id="logoutForm" method="POST" action="{{ route('logout') }}">
    @csrf
</form>

<script>
    /* ── Packs dynamiques ───────────────────────────── */
    function addPack() {
        const div = document.createElement('div');
        div.classList.add('pack-card');
        div.innerHTML = `
            <input type="text"   name="pack_name[]"  placeholder="Nom du pack">
            <input type="number" name="pack_price[]" placeholder="Prix (DH)" min="0">
            <textarea name="pack_desc[]" placeholder="Description"></textarea>
            <button type="button" class="btn-danger" onclick="this.parentElement.remove()">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        `;
        document.getElementById('packs').appendChild(div);
    }

    /* ── Prévisualisation galerie ───────────────────── */
    document.getElementById('galleryInput').addEventListener('change', function (e) {
        const container = document.getElementById('galleryPreview');
        Array.from(e.target.files).forEach(file => {
            const img    = document.createElement('img');
            img.src      = URL.createObjectURL(file);
            img.title    = 'Cliquer pour retirer';
            img.onclick  = function () { this.remove(); };
            container.appendChild(img);
        });
        // Reset so the same file can be re-selected if removed
        this.value = '';
    });

    /* ── Logout modal ───────────────────────────────── */
    function openLogoutModal()  { document.getElementById('logoutModal').style.display = 'flex'; }
    function closeLogoutModal() { document.getElementById('logoutModal').style.display = 'none'; }
    function confirmLogout()    { document.getElementById('logoutForm').submit(); }

    /* ── Google Maps ────────────────────────────────── */
    // initMap must be in the global scope so the Google Maps callback can reach it.
    // It is defined here at the top level — NOT inside DOMContentLoaded.
    function initMap() {
        const defaultPos = { lat: 34.020882, lng: -6.841650 };

        const map = new google.maps.Map(document.getElementById('map'), {
            center: defaultPos,
            zoom:   12,
        });

        let marker;

        map.addListener('click', function (e) {
            const pos = e.latLng;

            if (marker) marker.setMap(null);

            marker = new google.maps.Marker({ position: pos, map });

            document.getElementById('lat').value = pos.lat();
            document.getElementById('lng').value = pos.lng();
        });
    }
</script>

{{-- Replace YOUR_API_KEY with your actual Google Maps API key --}}
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script>

</body>
</html>