<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Espace Architecte</h2>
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
    </style>

    <div class="page-body">
        <p class="title">👷 Bienvenue, {{ auth()->user()->name }}</p>
        <div class="menu-grid">
            <a href="{{ route('architecte.projets') }}" class="menu-card">
                <div class="icon">🏗️</div>
                <h3>Mes Projets</h3>
            </a>
            <a href="{{ route('architecte.taches') }}" class="menu-card">
                <div class="icon">✅</div>
                <h3>Mes Tâches</h3>
            </a>
        </div>
    </div>
</x-app-layout>