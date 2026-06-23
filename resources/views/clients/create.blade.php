<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ajouter Client</h2>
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
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            color: white;
            font-size: 14px;
            outline: none;
        }
        .form-group input::placeholder { color: rgba(255,255,255,0.4); }
        .form-group input:focus {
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
            <a href="{{ route('clients.index') }}" class="btn-back">← Retour</a>
            <div class="form-card">
                <h2>👥 Ajouter un Client</h2>
                <form method="POST" action="{{ route('clients.store') }}">
                    @csrf
                    <div class="form-group">
                        <label>Nom complet</label>
                        <input type="text" name="nom" placeholder="Nom du client" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="email@exemple.com" required>
                    </div>
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" placeholder="+212 6xx xxx xxx">
                    </div>
                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="adresse" placeholder="Adresse complète">
                    </div>
                    <button type="submit" class="btn-submit">✅ Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>