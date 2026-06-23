<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clients</h2>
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
            <a href="{{ route('clients.create') }}" class="btn-add">+ Ajouter Client</a>
            <table>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Actions</th>
                </tr>
                @forelse($clients as $client)
                <tr>
                    <td>{{ $client->nom }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->telephone }}</td>
                    <td>{{ $client->adresse }}</td>
                    <td>
                        <a href="{{ route('clients.edit', $client->id) }}" class="btn-edit">Modifier</a>
                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete" 
        
                            onclick="return confirm('Supprimer ce client ?')">
    
                            Supprimer
</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; opacity:0.6; padding:30px;">
                        Aucun client trouvé
                    </td>
                </tr>
                @endforelse
            </table>
        </div>
    </div>
</x-app-layout>