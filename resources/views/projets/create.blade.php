<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ajouter Projet</h2>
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
        .form-group input::placeholder { color: rgba(255,255,255,0.4); }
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
                <h2>🏗️ Ajouter un Projet</h2>
                <form method="POST" action="{{ route('projets.store') }}">
                    @csrf
                    <div class="form-group">
                        <label>Nom du projet</label>
                        <input type="text" name="nom" placeholder="Nom du projet" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" placeholder="Description..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Date Début</label>
                        <input type="date" name="date_debut">
                    </div>
                    <div class="form-group">
                        <label>Date Fin</label>
                        <input type="date" name="date_fin">
                    </div>
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="statut">
                            <option value="en_attente">En attente</option>
                            <option value="en_cours">En cours</option>
                            <option value="terminé">Terminé</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Client</label>
                        <select name="client_id">
                            <option value="">-- Choisir un client --</option>
                            @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Architecte Responsable</label>
                         <select name="architecte_id" style="width:100%; padding:12px 16px;
            background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2);
            border-radius:10px; color:white; font-size:14px; outline:none;">
                            <option value="">-- Choisir un architecte --</option>
                             @foreach($architectes as $architecte)
                            <option value="{{ $architecte->id }}">{{ $architecte->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">✅ Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>