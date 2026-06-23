<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Espace Assistant</h2>
    </x-slot>

    <style>
        .page-body {
            background: linear-gradient(135deg, #0a1628 0%, #1a3a6e 50%, #0d47a1 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 700px;
            margin: 0 auto;
        }
        .menu-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            display: block;
        }
        .menu-card:hover {
            background: rgba(255,255,255,0.18);
            transform: translateY(-5px);
            color: white;
        }
        .menu-card .icon { font-size: 40px; margin-bottom: 15px; }
        .menu-card h3 { font-size: 18px; font-weight: bold; }
        .title { color: white; text-align: center; font-size: 24px;
                 font-weight: bold; margin-bottom: 30px; }
        .badge-info {
            background: rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.7);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            text-align: center;
            margin-bottom: 25px;
            max-width: 700px;
            margin: 0 auto 25px;
        }
    </style>

    <div class="page-body">
        <p class="title">🧑‍💼 Bienvenue, {{ auth()->user()->name }}</p>
        <p class="badge-info">⚠️ Mode consultation uniquement</p>
        <div class="menu-grid">
            <a href="{{ route('assistant.projets') }}" class="menu-card">
                <div class="icon">🏗️</div>
                <h3>Voir les Projets</h3>
            </a>
            <a href="{{ route('assistant.taches') }}" class="menu-card">
                <div class="icon">✅</div>
                <h3>Voir les Tâches</h3>
            </a>
        </div>
    </div>
</x-app-layout>