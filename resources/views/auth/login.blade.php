<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0a1628 0%, #1a3a6e 50%, #0d47a1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 50px 40px;
            width: 420px;
        }

        .card h1 {
            color: #ffffff;
            text-align: center;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .card p {
            color: rgba(255,255,255,0.6);
            text-align: center;
            margin-bottom: 35px;
            font-size: 14px;
        }

        label {
            color: #ffffff;
            font-size: 13px;
            display: block;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 20px;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 10px;
            color: #ffffff;
            font-size: 15px;
            outline: none;
        }

        input::placeholder { color: rgba(255,255,255,0.5); }

        input:focus {
            border-color: white;
            background: rgba(0,0,0,0.4);
        }

        button {
            width: 100%;
            padding: 14px;
            background: #ffffff;
            color: #1a3a6e;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
        }

        button:hover { background: #e3f2fd; }

        .error {
            background: rgba(255,0,0,0.2);
            border: 1px solid rgba(255,100,100,0.4);
            color: #ff9999;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>🏛️ Arch Pro</h1>
        <p>Connectez-vous à votre espace</p>

        @if($errors->any())
        <div class="error">Email ou mot de passe incorrect.</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" 
                   placeholder="email@exemple.com" 
                   value="{{ old('email') }}" required>

            <label>Mot de passe</label>
            <input type="password" name="password" 
                   placeholder="••••••••" required>

            <button type="submit">SE CONNECTER</button>
        </form>
    </div>
</body>
</html>