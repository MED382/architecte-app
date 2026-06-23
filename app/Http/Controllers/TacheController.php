<?php

namespace App\Http\Controllers;

use App\Models\Tache;
use App\Models\Projet;
use Illuminate\Http\Request;

class TacheController extends Controller
{
    public function index() {
    $user = request()->user();
    
    if ($user->role === 'admin') {
        $taches = Tache::with('projet')->get();
    } else {
        $taches = Tache::with('projet')
                      ->whereHas('projet', function($q) use ($user) {
                          $q->where('architecte_id', $user->id);
                      })->get();
    }
    
    return view('taches.index', compact('taches'));
}

    public function create() {
        $projets = Projet::all();
        return view('taches.create', compact('projets'));
    }

    public function store(Request $request) {
        Tache::create($request->all());
        return redirect()->route('taches.index');
    }

    public function edit(Tache $tache) {
        $projets = Projet::all();
        return view('taches.edit', compact('tache', 'projets'));
    }

    public function update(Request $request, Tache $tache) {
        $tache->update($request->all());
        return redirect()->route('taches.index');
    }

    public function destroy(Tache $tache) {
        $tache->delete();
        return redirect()->route('taches.index');
    }
}