<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mot de passe oublié</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body{margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;color:#111;background:#fff}
    .wrap{max-width:640px;margin:60px auto;padding:0 16px}
    h1{font:700 28px/1.2 Inter;margin:0 0 8px}
    p{color:#444}
    form{margin-top:16px}
    label{display:block;font:600 14px Inter;margin:0 0 6px}
    input[type="email"]{width:100%;height:44px;border:1px solid #d1d5db;border-radius:8px;padding:0 12px;font:400 14px Inter}
    .btn{margin-top:10px;height:44px;border:none;border-radius:8px;background:#3F71AC;color:#fff;font:700 14px Inter;padding:0 16px;cursor:pointer}
    .ok{background:#e8f7ee;border:1px solid #c9ebd8;color:#146c43;padding:10px 12px;border-radius:8px;margin:12px 0}
    .err{color:#b91c1c;font-size:13px;margin-top:6px}
    a{color:#0F2A4A}
  </style>
</head>
<body>
<div class="wrap">
  <h1>Réinitialiser votre mot de passe</h1>
  <p>Entrez votre adresse e-mail. Nous vous enverrons un lien pour définir un nouveau mot de passe.</p>

  @if (session('status'))
    <div class="ok">{{ session('status') }}</div>
  @endif

  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <label for="email">Adresse e-mail</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    @error('email') <div class="err">{{ $message }}</div> @enderror

    <button class="btn" type="submit">Envoyer le lien de réinitialisation</button>
  </form>

  <p style="margin-top:12px"><a href="{{ route('login') }}">← Retour à la connexion</a></p>
</div>
</body>
</html>