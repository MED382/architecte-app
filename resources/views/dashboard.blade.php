<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <style>
        .dashboard-body {
            background: linear-gradient(135deg, #0a1628 0%, #1a3a6e 50%, #0d47a1 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            color: white;
        }

        .stat-card h3 {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .stat-card p {
            font-size: 14px;
            opacity: 0.8;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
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

        .menu-card .icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .menu-card h3 {
            font-size: 18px;
            font-weight: bold;
        }

        .section-title {
            color: white;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
            opacity: 0.9;
        }
    </style>

    <div class="dashboard-body">
        <div style="max-width:1100px; margin:0 auto;">

            {{-- Stats --}}
            <p class="section-title">📊 Statistiques</p>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>{{ $totalClients ?? 0 }}</h3>
                    <p>👥 Clients</p>
                </div>
                <div class="stat-card">
                    <h3>{{ $totalProjets ?? 0 }}</h3>
                    <p>🏗️ Projets</p>
                </div>
                <div class="stat-card">
                    <h3>{{ $totalTaches ?? 0 }}</h3>
                    <p>✅ Tâches</p>
                </div>
            </div>

            {{-- Menu --}}
            <p class="section-title">🗂️ Menu Principal</p>
            <div class="menu-grid">
                <a href="{{ route('clients.index') }}" class="menu-card">
                    <div class="icon">👥</div>
                    <h3>Gérer les Clients</h3>
                </a>
                <a href="{{ route('projets.index') }}" class="menu-card">
                    <div class="icon">🏗️</div>
                    <h3>Gérer les Projets</h3>
                </a>
                <a href="{{ route('taches.index') }}" class="menu-card">
                    <div class="icon">✅</div>
                    <h3>Gérer les Tâches</h3>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>