<?php
namespace App\Http\Controllers;
use App\Models\Lavage;
use App\Models\Pack;
use App\Models\LavageImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LavageController extends Controller
{
 function store(Request $request)
{
    dd($request->all(), $request->file('images'));
    $request->validate([
        'nom' => 'required',
        'type' => 'required',
        'telephone' => 'required',
        'localisation' => 'required',
    ]);

    $photoPath = null;

    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('lavages', 'public');
    }

    $lavage = Lavage::create([
        'name' => $request->nom,
        'photo' => $photoPath,
        'telephone' => $request->telephone,
        'type' => $request->type,
        'user_id' => auth()->id(),
        'localisation' => $request->localisation,
    ]);

    // packs
    if ($request->pack_name) {
        foreach ($request->pack_name as $i => $name) {
            Pack::create([
                'lavage_id' => $lavage->id,
                'name' => $name,
                'price' => $request->pack_price[$i] ?? 0,
            ]);
        }
    }

    // images
   if ($request->hasFile('images'))
{
    foreach ($request->file('images') as $img)
    {
        $path = $img->store('lavages', 'public');

        LavageImage::create([
            'lavage_id' => $lavage->id,
            'image' => $path,
        ]);
    }
}

    return redirect()->route('dashboard-lavage')->with('success', 'Lavage ajouté');
}
}