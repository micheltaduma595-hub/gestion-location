<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\Locataire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class HouseController extends Controller
{
    public function index()
    {
        $this->authorizeStaff();

        $houses = House::latest()->get();
        $totalHouses = $houses->count();
        $availableHouses = $houses->where('status', 'disponible')->count();
        $rentedHouses = $houses->where('status', 'louee')->count();

        return view('houses.index', compact('houses', 'totalHouses', 'availableHouses', 'rentedHouses'));
    }

    // Afficher le formulaire de création (réservé au gestionnaire/admin)
    public function create()
    {
        $this->authorizeStaff();

        return view('houses.create');
    }

    // Enregistrer une nouvelle maison
    public function store(Request $request)
    {
        $this->authorizeStaff();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'address' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;

        // Vérification ultra-sécurisée : on s' assure que le fichier est présent et valide
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file && $file->isValid()) {
                $imagePath = $file->store('houses', 'public');
            }
        }

        House::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'address' => $request->address,
            'image' => $imagePath,
            'status' => 'disponible',
        ]);

        return redirect()->route('houses.index')->with('success', 'Maison publiée avec succès !');
    }

    // Afficher les détails d'une maison
    public function show(House $house)
    {
        $this->authorizeStaff();

        return view('houses.show', compact('house'));
    }

    // Afficher le formulaire de modification
    public function edit(House $house)
    {
        $this->authorizeStaff();

        return view('houses.edit', compact('house'));
    }

    // Mettre à jour les informations d'une maison
    public function update(Request $request, House $house)
    {
        $this->authorizeStaff();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'address' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $house->image;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file && $file->isValid()) {
                // Supprimer l'ancienne image si elle existe
                if ($house->image) {
                    Storage::disk('public')->delete($house->image);
                }
                $imagePath = $file->store('houses', 'public');
            }
        }

        $house->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'address' => $request->address,
            'image' => $imagePath,
        ]);
        $house->syncOccupancyStatus();

        return redirect()->route('houses.index')->with('success', 'Maison mise à jour avec succès !');
    }

    // Supprimer une maison
    public function destroy(House $house)
    {
        $this->authorizeStaff();

        if ($house->image) {
            Storage::disk('public')->delete($house->image);
        }

        $house->delete();

        return redirect()->route('houses.index')->with('success', 'Maison supprimée avec succès !');
    }

    // Permet à un client connecté de choisir une maison depuis l'accueil
    public function clientChoisir(House $house)
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['client', 'locataire'], true), 403);

        DB::transaction(function () use ($house, $user): void {
            $lockedHouse = House::query()->lockForUpdate()->findOrFail($house->id);

            if ($lockedHouse->isOccupied()) {
                throw ValidationException::withMessages([
                    'house' => 'Désolé, cette maison n\'est plus disponible.',
                ]);
            }

            $locataire = Locataire::where('email', $user->email)->first();

            if (! $locataire) {
                $locataire = Locataire::create([
                    'nom' => $user->name,
                    'prenom' => '',
                    'telephone' => $user->phone ?? '',
                    'email' => $user->email,
                    'profession' => 'Non spécifié',
                ]);
            }

            $lockedHouse->update(['locataire_id' => $locataire->id]);
            $lockedHouse->syncOccupancyStatus();
        });

        return redirect()->route('dashboard')->with('success', 'Félicitations ! Vous avez choisi cette maison avec succès.');
    }

    private function authorizeStaff(): void
    {
        abort_unless(
            in_array(auth()->user()->role, [User::ROLE_ADMIN, User::ROLE_MANAGER], true),
            403
        );
    }
}
