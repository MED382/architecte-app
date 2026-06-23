<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class ProjetController extends Controller

{
    public function index() {
    $user = request()->user();
    
    if ($user->role === 'admin') {
        $projets = Projet::with('client', 'architecte')->get();
    } else {
        $projets = Projet::with('client', 'architecte')
                       ->where('architecte_id', $user->id)
                       ->get();
    }
    
    return view('projets.index', compact('projets'));
}
    public function create() {
        $clients = Client::all();
        $architectes = User::all();
        return view('projets.create', compact('clients', 'architectes'));
    }

    public function store(Request $request) {
        Projet::create($request->all());
        return redirect()->route('projets.index');
    }

    public function edit(Projet $projet) {
        $clients = Client::all();
        $architectes = User::all();
        return view('projets.edit', compact('projet', 'clients', 'architectes'));
    }

    public function update(Request $request, Projet $projet) {
        $projet->update($request->all());
        return redirect()->route('projets.index');
    }

    public function destroy(Projet $projet) {
        $projet->delete();
        return redirect()->route('projets.index');
    }
}