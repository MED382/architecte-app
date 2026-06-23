<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tâches</h2>
    </x-slot>

    <style>
        .page-body {
            background: linear-gradient(135deg, #0a1628 0%, #1a3a6e 50%, #0d47a1 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .btn-add {
            background: white;
            color: #1a3a6e;
            padding: 10px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 25px;
            transition: all 0.3s;
        }
        .btn-add:hover { transform: translateY(-2px); }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            color: white;
        }
        th {
            background: rgba(255,255,255,0.15);
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        tr:hover td { background: rgba(255,255,255,0.05); }
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-faire { background: rgba(234,179,8,0.3); color: #fde047; }
        .badge-cours { background: rgba(59,130,246,0.3); color: #93c5fd; }
        .badge-termine { background: rgba(34,197,94,0.3); color: #86efac; }
        .btn-edit {
            background: rgba(59,130,246,0.5);
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }
        .btn-delete {
            background: rgba(239,68,68,0.5);
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            margin-left: 8px;
        }
    </style>

    <div class="page-body">
        <div style="max-width:1100px; margin:0 auto;">
            <a href="{{ route('taches.create') }}" class="btn-add">+ Ajouter Tâche</a>
            <table>
                <tr>
                    <th>Titre</th>
                    <th>Statut</th>
                    <th>Projet</th>
                    <th>Actions</th>
                </tr>
                @forelse($taches as $tache)
                <tr>
                    <td>{{ $tache->titre }}</td>
                    <td>
                        <span class="badge
                            {{ $tache->statut == 'à_faire' ? 'badge-faire' : '' }}
                            {{ $tache->statut == 'en_cours' ? 'badge-cours' : '' }}
                            {{ $tache->statut == 'terminée' ? 'badge-termine' : '' }}">
                            {{ $tache->statut }}
                        </span>
                    </td>
                    <td>{{ $tache->projet->nom ?? '-' }}</td>
                    <td>
                        <a href="{{ route('taches.edit', $tache->id) }}" class="btn-edit">Modifier</a>
                        <form action="{{ route('taches.destroy', $tache->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete"
        
                            onclick="return confirm('Supprimer cette tâche ?')">
    
                            Supprimer

                        </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; opacity:0.6; padding:30px;">
                        Aucune tâche trouvée
                    </td>
                </tr>
                @endforelse
            </table>
        </div>
    </div>
</x-app-layout>