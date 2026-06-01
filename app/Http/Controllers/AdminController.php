<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Devis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalClients = Client::count();
        $totalDevis = Devis::count();
        $devisEnAttente = Devis::where('statut', 'En attente')->count();
        $devisAcceptes = Devis::where('statut', 'Accepté')->count();
        
        return view('admin.dashboard', compact('totalClients', 'totalDevis', 'devisEnAttente', 'devisAcceptes'));
    }

    public function clients()
    {
        $clients = Client::all();
        return view('admin.clients', compact('clients'));
    }

    public function createClient()
    {
        return view('admin.create_client');
    }

    public function storeClient(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'nullable|string',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'nullable|unique:clients,telephone',
            'adresse' => 'nullable|string',
            'role' => 'required|in:client,admin',
            'password' => 'required|min:4'
        ]);

        Client::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'role' => $request->role,
            'mot_de_passe' => Hash::make($request->password)
        ]);

        return redirect()->route('admin.clients')->with('success', 'Client créé');
    }

    public function destroyClient(Client $client)
    {
        if ($client->role === 'admin') {
            return back()->with('error', 'Impossible de supprimer un admin');
        }
        $client->delete();
        return back()->with('success', 'Client supprimé');
    }

    public function devis()
    {
        $devis = Devis::with('client')->latest()->get();
        return view('admin.devis', compact('devis'));
    }

    public function updateStatut(Request $request, Devis $devis)
    {
        $request->validate([
            'statut' => 'required|in:En attente,Accepté,Refusé'
        ]);
        
        $devis->update(['statut' => $request->statut]);
        return back()->with('success', 'Statut mis à jour');
    }

    public function destroyDevis(Devis $devis)
    {
        $devis->delete();
        return back()->with('success', 'Devis supprimé');
    }
}