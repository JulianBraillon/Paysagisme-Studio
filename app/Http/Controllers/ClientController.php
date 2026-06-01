<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function dashboard()
    {
        $devis = auth()->user()->devis()->latest()->take(5)->get();
        return view('client.dashboard', compact('devis'));
    }

    public function mesDevis()
    {
        $devis = auth()->user()->devis()->latest()->get();
        return view('client.devis', compact('devis'));
    }

    public function createDevis()
    {
        return view('client.create_devis');
    }

    public function storeDevis(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'montant' => 'required|numeric|min:0'
        ]);

        Devis::create([
            'client_id' => auth()->id(),
            'description' => $request->description,
            'montant' => $request->montant,
            'statut' => 'En attente',
            'date_creation' => now()
        ]);

        return redirect()->route('client.devis')->with('success', 'Devis créé avec succès');
    }

    public function profil()
    {
        return view('client.profil');
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|email|unique:clients,email,' . $user->id,
            'telephone' => 'nullable|unique:clients,telephone,' . $user->id,
            'adresse' => 'nullable|string',
            'password' => 'nullable|min:4|confirmed'
        ]);

        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->email = $request->email;
        $user->telephone = $request->telephone;
        $user->adresse = $request->adresse;
        
        if ($request->password) {
            $user->mot_de_passe = Hash::make($request->password);
        }
        
        $user->save();
        
        return back()->with('success', 'Profil mis à jour');
    }

    public function destroyCompte()
    {
        $user = auth()->user();
        auth()->logout();
        $user->delete();
        
        return redirect()->route('login')->with('success', 'Compte supprimé');
    }

    public function destroyDevis(Devis $devis)
    {
        if ($devis->client_id !== auth()->id() || $devis->statut !== 'En attente') {
            abort(403);
        }
        
        $devis->delete();
        return back()->with('success', 'Devis supprimé');
    }

    public function updateDevis(Request $request, Devis $devis)
    {
        if ($devis->client_id !== auth()->id() || $devis->statut !== 'En attente') {
            abort(403);
        }
        
        $request->validate([
            'description' => 'required|string',
            'montant' => 'required|numeric|min:0'
        ]);
        
        $devis->update([
            'description' => $request->description,
            'montant' => $request->montant
        ]);
        
        return back()->with('success', 'Devis modifié');
    }
}