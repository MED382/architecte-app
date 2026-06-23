<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier Projet</h2>
    </x-slot>

    <style>
        .page-body {
            background: linear-gradient(135deg, #0a1628 0%, #1a3a6e 50%, #0d47a1 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .form-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            margin: 0 auto;
        }
        .form-card h2 { color: white; margin-bottom: 30px; font-size: 22px; }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            color: rgba(255,255,255,0.8);
            font-size: 13px;
            display: block;
            margin-bottom: 8px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            color: white;
            font-size: 14px;
            outline: none;
        }
        .form-group select option { background: #1a3a6e; color: white; }
        .form-group input:focus, .form-group select:focus {
            border-color: rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.15);
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: white;
            color: #1a3a6e;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-submit:hover { background: #e3f2fd; transform: translateY(-2px); }
        .btn-back {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 13px;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>

    <div class="page-body">
        <div style="max-width:600px; margin:0 auto;">
            <a href="{{ route('projets.index') }}" class="btn-back">← Retour</a>
            <div class="form-card">
                <h2>✏️ Modifier le Projet</h2>
                <form method="POST" action="{{ route('projets.update', $projet->id) }}">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label>Nom du projet</label>
                        <input type="text" name="nom" value="{{ $projet->nom }}" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3">{{ $projet->description }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Date Début</label>
                        <input type="date" name="date_debut" value="{{ $projet->date_debut }}">
                    </div>
                    <div class="form-group">
                        <label>Date Fin</label>
                        <input type="date" name="date_fin" value="{{ $projet->date_fin }}">
                    </div>
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="statut">
                            <option value="en_attente" {{ $projet->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="en_cours" {{ $projet->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                            <option value="terminé" {{ $projet->statut == 'terminé' ? 'selected' : '' }}>Terminé</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Client</label>
                        <select name="client_id">
                            @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ $projet->client_id == $client->id ? 'selected' : '' }}>
                                {{ $client->nom }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">💾 Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>