<?php

// use Illuminate\Support\Facades\Route;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Validation\Rules;
// use App\Http\Controllers\LavageController;
// use App\Models\User;
// use App\Models\Lavage;
// use App\Models\Reservation;

// // /* =========================================================
// //    PUBLIC ROUTES (no login required)
// // ========================================================= */
// // Route::get('washcar', fn () => view('washcar'))->name('washcar');
// // // Login page
// // Route::get('/', function () {
// //     return view('login');
// // })->name('login');

// // // Process login
// // Route::post('/login', function (Request $request) {
// //     $credentials = $request->validate([
// //         'email'    => ['required', 'email'],
// //         'password' => ['required'],
// //     ]);

// //     if (Auth::attempt($credentials)) {
// //         $request->session()->regenerate();

// //         return Auth::user()->role === 'proprietaire'
// //             ? redirect()->route('dashboard-lavage')
// //             : redirect()->route('home');
// //     }

// //     return back()->withErrors([
// //         'email' => 'Email ou mot de passe incorrect.',
// //     ])->onlyInput('email');
// // })->name('login.post');

// // // Process register
// // Route::post('/register', function (Request $request) {
// //     $request->validate([
// //         'name'     => ['required', 'string', 'max:255'],
// //         'email'    => ['required', 'email', 'max:255', 'unique:users'],
// //         'phone'    => ['nullable', 'string', 'max:20'],
// //         'role'     => ['required', 'in:user,proprietaire'],
// //         'password' => ['required', 'confirmed', Rules\Password::defaults()],
// //     ]);

// //     $user = User::create([
// //         'name'     => $request->name,
// //         'email'    => $request->email,
// //         'password' => Hash::make($request->password),
// //         'phone'    => $request->phone,
// //         'role'     => $request->role,
// //     ]);

// //     Auth::login($user);
// //     $request->session()->regenerate();

// //     return $user->role === 'proprietaire'
// //         ? redirect()->route('dashboard-lavage')
// //         : redirect()->route('home');
// // })->name('register.post');

// // // Blog page (public)
// // Route::get('/blogs', fn () => view('blogs'))->name('blogs');

// // // Lavage listings (public)
// // Route::get('/lavage-mobile', function () {
// //     $lavages = Lavage::where('type', 'mobile')->with('packs')->get();
// //     return view('lavage-mobile', compact('lavages'));
// // })->name('lavage-mobile');

// // Route::get('/lavage-local', function () {
// //     $lavages = Lavage::where('type', 'local')->with('packs')->get();
// //     return view('lavage-local', compact('lavages'));
// // })->name('lavage-local');

// // // Lavage detail page (public — guests can view before logging in to reserve)
// // Route::get('/lavage/{id}', function ($id) {
// //     $lavage = Lavage::with(['packs', 'images'])->findOrFail($id);
// //     return view('lavage-details', compact('lavage'));
// // })->name('lavage.details');

// // // Home page (public)
// // Route::get('/home', function () {
// //     $lavages     = Lavage::with('packs')->get();
// //     $recommended = Lavage::latest()->take(3)->get();
// //     return view('home', compact('lavages', 'recommended'));
// // })->name('home');


// // /* =========================================================
// //    AUTHENTICATED ROUTES
// // ========================================================= */
// // Route::middleware('auth')->group(function () {

// //     // ── Logout ──────────────────────────────────────────
// //     Route::post('/logout', function (Request $request) {
// //         Auth::logout();
// //         $request->session()->invalidate();
// //         $request->session()->regenerateToken();
// //         return redirect()->route('login');
// //     })->name('logout');

// //     // ── Client dashboard ────────────────────────────────
// //     Route::get('/dashboard', function () {
// //         $user         = Auth::user();
// //         $lavages      = Lavage::where('user_id', $user->id)->get();
// //         $reservations = Reservation::with(['lavage', 'pack'])
// //             ->where('user_id', $user->id)
// //             ->get();
// //         return view('dashboard', compact('user', 'lavages', 'reservations'));
// //     })->name('dashboard');

// //     // ── Owner dashboard ─────────────────────────────────
// //     Route::get('/dashboard-lavage', function () {
// //         $lavageIds    = Lavage::where('user_id', Auth::id())->pluck('id');
// //         $reservations = Reservation::with(['user', 'pack', 'lavage'])
// //             ->whereIn('lavage_id', $lavageIds)
// //             ->latest()
// //             ->get();
// //         return view('dashboard-lavage', compact('reservations'));
// //     })->name('dashboard-lavage');

// //     // ── Profil ──────────────────────────────────────────
// //     Route::get('/profil', function () {
// //         $user         = Auth::user();
// //         $lavages      = Lavage::where('user_id', $user->id)->get();
// //         $reservations = Reservation::with(['lavage', 'pack'])
// //             ->where('user_id', $user->id)
// //             ->get();
// //         return view('profil', compact('lavages', 'reservations'));
// //     })->name('profil');

// //     Route::post('/profil/update', function (Request $request) {
// //         $request->validate([
// //             'name'  => ['required', 'string', 'max:255'],
// //             'email' => ['required', 'email', 'unique:users,email,' . Auth::id()],
// //             'phone' => ['nullable', 'string', 'max:20'],
// //         ]);

// //         Auth::user()->update($request->only('name', 'email', 'phone'));

// //         return back()->with('success', 'Profil mis à jour avec succès.');
// //     })->name('profil.update');

// //     // ── Add lavage ──────────────────────────────────────
// //     Route::get('/ajouter-lavage', fn () => view('ajouter'))->name('lavage.add');
// //     Route::post('/lavage/store', [LavageController::class, 'store'])->name('lavage.store');

// //     // ── Edit lavage ─────────────────────────────────────
// //     Route::get('/edit', fn () => view('edit'))->name('edit');

// //     Route::post('/lavage/update', function (Request $request) {
// //         $request->validate([
// //             'id'          => ['required', 'exists:lavages,id'],
// //             'name'        => ['required', 'string', 'max:255'],
// //             'type'        => ['required', 'in:local,mobile'],
// //             'telephone'   => ['nullable', 'string', 'max:20'],
// //             'localisation'=> ['nullable', 'string', 'max:255'],
// //         ]);

// //         $lavage = Lavage::findOrFail($request->id);

// //         // Make sure the authenticated user owns this lavage
// //         abort_if($lavage->user_id !== Auth::id(), 403);

// //         $lavage->update([
// //             'name'        => $request->name,
// //             'type'        => $request->type,
// //             'telephone'   => $request->telephone,
// //             'localisation'=> $request->localisation,
// //         ]);

// //         return back()->with('success', 'Lavage mis à jour.');
// //     })->name('lavage.update');

// //     // ── Reservations (client) ────────────────────────────
// //     Route::get('/reservations', function () {
// //         $reservations = Reservation::with(['lavage', 'pack'])
// //             ->where('user_id', Auth::id())
// //             ->latest()
// //             ->get();
// //         return view('reservations', compact('reservations'));
// //     })->name('reservations');

// //     Route::post('/reservation/store', function (Request $request) {
// //         $request->validate([
// //             'lavage_id' => ['required', 'exists:lavages,id'],
// //             'pack_id'   => ['required', 'exists:packs,id'],
// //             'date'      => ['required', 'date', 'after_or_equal:today'],
// //             'time'      => ['required'],
// //         ]);

// //         Reservation::create([
// //             'user_id'   => Auth::id(),
// //             'lavage_id' => $request->lavage_id,
// //             'pack_id'   => $request->pack_id,
// //             'date'      => $request->date,
// //             'time'      => $request->time,
// //             'status'    => 'pending',
// //         ]);

// //         return back()->with('success', 'Réservation envoyée avec succès.');
// //     })->name('reservation.store');

// //     // ── Reservation accept / refuse (owner only) ─────────
// //     Route::post('/reservation/{id}/accept', function ($id) {
// //         $reservation = Reservation::findOrFail($id);

// //         // Verify the authenticated user owns the lavage linked to this reservation
// //         abort_if($reservation->lavage->user_id !== Auth::id(), 403);

// //         $reservation->update(['status' => 'accepted']);

// //         return back()->with('success', 'Réservation acceptée.');
// //     })->name('reservation.accept');

// //     Route::post('/reservation/{id}/refuse', function ($id) {
// //         $reservation = Reservation::findOrFail($id);

// //         abort_if($reservation->lavage->user_id !== Auth::id(), 403);

// //         $reservation->update(['status' => 'refused']);

// //         return back()->with('success', 'Réservation refusée.');
// //     })->name('reservation.refuse');
// // });

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Http\Controllers\LavageController;
use App\Models\User;
use App\Models\Lavage;
use App\Models\Reservation;

/* =========================================================
   PUBLIC ROUTES (no login required)
========================================================= */

// ── Page principale : washcar.blade.php ─────────────────
Route::get('/', function () {
    $lavages     = Lavage::with('packs')->get();
    $recommended = Lavage::with('packs')->latest()->take(3)->get();
    return view('washcar', compact('lavages', 'recommended'));
})->name('home');

// Alias /washcar → même vue
Route::get('/washcar', function () {
    $lavages     = Lavage::with('packs')->get();
    $recommended = Lavage::with('packs')->latest()->take(3)->get();
    return view('washcar', compact('lavages', 'recommended'));
})->name('washcar');

// Process login
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return Auth::user()->role === 'proprietaire'
            ? redirect()->route('dashboard-lavage')
            : redirect()->route('dashboard');
    }

    return back()->withErrors([
        'email' => 'Email ou mot de passe incorrect.',
    ])->onlyInput('email');
})->name('login.post');

// Process register
Route::post('/register', function (Request $request) {
    $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'max:255', 'unique:users'],
        'phone'    => ['nullable', 'string', 'max:20'],
        'role'     => ['required', 'in:user,proprietaire'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'phone'    => $request->phone,
        'role'     => $request->role,
    ]);

    Auth::login($user);
    $request->session()->regenerateToken();

    return $user->role === 'proprietaire'
        ? redirect()->route('dashboard-lavage')
        : redirect()->route('home');
})->name('register.post');

// Blog page (public)
Route::get('/blogs', fn () => view('blogs'))->name('blogs');

// Lavage listings (public)
Route::get('/lavage-mobile', function () {
    $lavages = Lavage::where('type', 'mobile')->with('packs')->get();
    return view('lavage-mobile', compact('lavages'));
})->name('lavage-mobile');

Route::get('/lavage-local', function () {
    $lavages = Lavage::where('type', 'local')->with('packs')->get();
    return view('lavage-local', compact('lavages'));
})->name('lavage-local');

// Lavage detail page (public)
Route::get('/lavage/{id}', function ($id) {
    $lavage = Lavage::with(['packs', 'images'])->findOrFail($id);
    return view('lavage-details', compact('lavage'));
})->name('lavage.details');

Route::get('/login', function () {
    return redirect()->route('home');
})->name('login');

// ── Reservation store (requires login) ──────────────────
Route::post('/reservation/store', function (Request $request) {
    if (!Auth::check()) {
        return redirect()->route('home')->with('login_required', true);
    }

    $request->validate([
        'lavage_id' => ['required', 'exists:lavages,id'],
        'pack_id'   => ['required', 'exists:packs,id'],
        'date'      => ['required', 'date', 'after_or_equal:today'],
        'time'      => ['required'],
    ]);

    Reservation::create([
        'user_id'   => Auth::id(),
        'lavage_id' => $request->lavage_id,
        'pack_id'   => $request->pack_id,
        'date'      => $request->date,
        'time'      => $request->time,
        'status'    => 'pending',
    ]);

    return back()->with('success', 'Réservation envoyée avec succès.');
})->name('reservation.store');

/* =========================================================
   AUTHENTICATED ROUTES
========================================================= */
Route::middleware('auth')->group(function () {

    // ── Logout ──────────────────────────────────────────
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    })->name('logout');

    // ── Client dashboard ────────────────────────────────
    Route::get('/dashboard', function () {
        $user         = Auth::user();
        $lavages      = Lavage::where('user_id', $user->id)->get();
        $reservations = Reservation::with(['lavage', 'pack'])
            ->where('user_id', $user->id)
            ->get();
        return view('dashboard', compact('user', 'lavages', 'reservations'));
    })->name('dashboard');

    // ── Owner dashboard ─────────────────────────────────
    Route::get('/dashboard-lavage', function () {
        $lavageIds    = Lavage::where('user_id', Auth::id())->pluck('id');
        $reservations = Reservation::with(['user', 'pack', 'lavage'])
            ->whereIn('lavage_id', $lavageIds)
            ->latest()
            ->get();
        return view('dashboard-lavage', compact('reservations'));
    })->name('dashboard-lavage');

    // ── Profil ──────────────────────────────────────────
    Route::get('/profil', function () {
        $user         = Auth::user();
        $lavages      = Lavage::where('user_id', $user->id)->get();
        $reservations = Reservation::with(['lavage', 'pack'])
            ->where('user_id', $user->id)
            ->get();
        return view('profil', compact('lavages', 'reservations'));
    })->name('profil');

    Route::post('/profil/update', function (Request $request) {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . Auth::id()],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        Auth::user()->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profil mis à jour avec succès.');
    })->name('profil.update');

    // ── Add lavage ──────────────────────────────────────
    Route::get('/ajouter-lavage', fn () => view('ajouter'))->name('lavage.add');
    Route::post('/lavage/store', [LavageController::class, 'store'])->name('lavage.store');

    // ── Edit lavage ─────────────────────────────────────
    Route::get('/edit', fn () => view('edit'))->name('edit');

    Route::post('/lavage/update', function (Request $request) {
        $request->validate([
            'id'           => ['required', 'exists:lavages,id'],
            'name'         => ['required', 'string', 'max:255'],
            'type'         => ['required', 'in:local,mobile'],
            'telephone'    => ['nullable', 'string', 'max:20'],
            'localisation' => ['nullable', 'string', 'max:255'],
        ]);

        $lavage = Lavage::findOrFail($request->id);
        abort_if($lavage->user_id !== Auth::id(), 403);

        $lavage->update([
            'name'         => $request->name,
            'type'         => $request->type,
            'telephone'    => $request->telephone,
            'localisation' => $request->localisation,
        ]);

        return back()->with('success', 'Lavage mis à jour.');
    })->name('lavage.update');

    // ── Reservations (client) ────────────────────────────
    Route::get('/reservations', function () {
        $reservations = Reservation::with(['lavage', 'pack'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        return view('reservations', compact('reservations'));
    })->name('reservations');

    // ── Reservation accept / refuse (owner only) ─────────
    Route::post('/reservation/{id}/accept', function ($id) {
        $reservation = Reservation::findOrFail($id);
        abort_if($reservation->lavage->user_id !== Auth::id(), 403);
        $reservation->update(['status' => 'accepted']);
        return back()->with('success', 'Réservation acceptée.');
    })->name('reservation.accept');

    Route::post('/reservation/{id}/refuse', function ($id) {
        $reservation = Reservation::findOrFail($id);
        abort_if($reservation->lavage->user_id !== Auth::id(), 403);
        $reservation->update(['status' => 'refused']);
        return back()->with('success', 'Réservation refusée.');
    })->name('reservation.refuse');
});