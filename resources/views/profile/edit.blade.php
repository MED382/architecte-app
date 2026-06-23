<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mon Profil</h2>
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
            margin: 0 auto 30px;
        }
        .form-card h2 {
            color: white;
            margin-bottom: 25px;
            font-size: 20px;
        }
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
        .form-group input:focus {
            border-color: rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.15);
        }
        .btn-submit {
            padding: 12px 25px;
            background: white;
            color: #1a3a6e;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-submit:hover { background: #e3f2fd; transform: translateY(-2px); }
        .btn-danger {
            padding: 12px 25px;
            background: rgba(239,68,68,0.3);
            color: white;
            border: 1px solid rgba(239,68,68,0.5);
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-danger:hover { background: rgba(239,68,68,0.5); }
        .success-msg {
            background: rgba(34,197,94,0.2);
            border: 1px solid rgba(34,197,94,0.3);
            color: #86efac;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .error-msg {
            background: rgba(239,68,68,0.2);
            border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .role-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
            background: rgba(59,130,246,0.3);
            color: #93c5fd;
            border: 1px solid rgba(59,130,246,0.4);
        }
    </style>

    <div class="page-body">

        {{-- Infos personnelles --}}
        <div class="form-card">
            <h2>👤 Informations Personnelles</h2>
            <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>

            @if(session('status') === 'profile-updated')
            <div class="success-msg">✅ Profil mis à jour avec succès !</div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('patch')

                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" required>
                    @error('name')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" required>
                    @error('email')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">💾 Sauvegarder</button>
            </form>
        </div>

        {{-- Changer mot de passe --}}
        <div class="form-card">
            <h2>🔒 Changer le Mot de Passe</h2>

            @if(session('status') === 'password-updated')
            <div class="success-msg">✅ Mot de passe mis à jour !</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf @method('put')

                <div class="form-group">
                    <label>Mot de passe actuel</label>
                    <input type="password" name="current_password" placeholder="••••••••">
                    @error('current_password')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="password" placeholder="••••••••">
                    @error('password')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••">
                </div>

                <button type="submit" class="btn-submit">🔑 Mettre à jour</button>
            </form>
        </div>

        {{-- Supprimer compte --}}
        <div class="form-card">
            <h2>⚠️ Supprimer le Compte</h2>
            <p style="color:rgba(255,255,255,0.6); font-size:13px; margin-bottom:20px;">
                Cette action est irréversible. Toutes vos données seront supprimées.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf @method('delete')

                <div class="form-group">
                    <label>Confirmez votre mot de passe</label>
                    <input type="password" name="password" placeholder="••••••••">
                    @error('password', 'userDeletion')
                    <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-danger">🗑️ Supprimer mon compte</button>
            </form>
        </div>

    </div>
</x-app-layout>