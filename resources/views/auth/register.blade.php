<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Créer votre compte</title>
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@300;400;600;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root { --blue:#3F71AC; --ink:#0F2A4A; --line:#E5E7EB; --muted:#6B7280; }

    *{ box-sizing:border-box; }
    html,body{ height:100dvh; overflow:hidden; }        /* one screen, no scroll */
    body{ margin:0; font-family:'Open Sans',sans-serif; color:#111; background:#fff; }

    /* Layout */
    /* Layout */
.container{ display:flex; height:100dvh; width:100vw; }
.left{
  flex:0 0 40%;
  margin:16px 0 16px 16px;
  background:url('/images/yy.avif') center/cover no-repeat;
}
.right{
  flex:0 0 45%;
  margin-top: 30px;
  /* pull the whole column up and remove the stretchy last row */
  padding:18px 48px 22px;
  display:grid;
  grid-template-rows:auto auto auto auto;  /* title, socials, divider, form */
  row-gap:8px;
  align-content:start;                     /* keep everything packed at the top */
  max-width:780px;
}

/* Header – tighter top, small drop between title/subtitle */
h1{ font-family:'Montserrat',sans-serif; font-size:40px; line-height:1.15; margin:0 0 4px; }
.subtitle{ font-size:16px; color:#374151; margin:0 0 6px; }

/* Social – closer to header, a hair more air below */
.social-buttons{
  display:flex;
  gap:12px;
  margin:6px 0 10px;
}

.social-btn{
  flex:1;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px;

  height:40px;
  padding:0 14px;

  background:#fff;
  border:1px solid #D1D5DB;
  border-radius:6px;           /* set to 0 if you want sharp corners */
  color:#111827;
  font-weight:600;
  text-decoration:none;        /* kill the underline */
  transition:background .15s, border-color .15s, box-shadow .15s;
}

.social-btn:hover{
  background:#F9FAFB;
  border-color:#C9D1DB;
}

.social-btn:active{
  background:#F3F4F6;
}

.social-btn:focus-visible{
  outline:2px solid #2563EB;
  outline-offset:2px;
}

.social-buttons img{
  width:18px;
  height:18px;
  display:block;
}


/* Divider ("ou") */
.divider{ display:flex; align-items:center; gap:12px; color:#6B7280; margin:4px 0 8px; }
.divider::before, .divider::after{ content:""; flex:1; height:1px; background:#E5E7EB; }

/* FORM – move up and add breathing room between controls */
form{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:18px 14px;            /* more vertical spacing, a bit more horizontal too */
  align-content:start;
  max-width:640px;
  margin-top:10px;          /* was 30px */
}
form label{
  display:block;
  font-family:'Inter',sans-serif;
  font-weight:400;
  font-size:20px;
  line-height:1.2;
  color:#0F2A4A;
  margin:0 0 8px;           /* more space under labels */
}
form input{
  width:100%; height:42px;  /* slightly taller for comfort */
  border:1px solid #D1D5DB; border-radius:0; padding:8px 10px; font-size:14px;
}
form input::placeholder{ color:#9CA3AF; }

.full-row{ grid-column:1 / -1; }

.role-label{
  grid-column:1/-1; font-family:'Inter',sans-serif; font-weight:600;
  font-size:20px; color:#0F2A4A; margin-top:0;
}
.role-selection{
  grid-column:1/-1; display:flex; align-items:center; gap:18px;
  font-family:'Inter',sans-serif; font-size:16px; color:#111;
}
.role-selection input[type="radio"]{
  width:16px; height:16px; accent-color:#0F2A4A; vertical-align:-2px; margin-right:6px;
}

.submit-btn{
  grid-column:1/-1; height:44px; border:none; border-radius:0;
  background:#3F71AC; color:#fff; font-weight:700; font-size:15px; cursor:pointer;
}

/* Place the login hint closer to the button */
.login-link{ grid-column:1/-1; text-align:center; font-size:15px; margin-top:6px; }
.login-link a{ color:#111; font-weight:700; text-decoration:none; }

/* Compact mode for shorter screens still fits one page */
@media (max-height: 820px){
  .right{ padding:14px 40px 18px; row-gap:6px; }
  h1{ font-size:36px; margin-bottom:2px; }
  .subtitle{ font-size:15px; margin-bottom:6px; }
  .social-buttons button{ height:38px; }
  form{ gap:14px 12px; }
  form input{ height:40px; font-size:13.5px; }
  .submit-btn{ height:42px; font-size:14px; }
}

/* Stack on small widths */
@media (max-width:1100px){
  .left{ display:none; }
  .right{ flex:1 1 auto; padding:22px 20px; margin:0 auto; max-width:720px; }
  form{ grid-template-columns:1fr; }
}
@media (max-width: 1440px){
  h1{ font-size:38px; }
}
@media (max-width: 1366px){
  .right{ padding:16px 40px 20px; }
  form{ gap:16px 12px; }
  form input{ height:40px; }
}

  </style>
</head>
<body>
<div class="container">
  <div class="left"></div>

  <div class="right">
    <h1>Créez votre compte</h1>
    <p class="subtitle">L’expertise locale, à portée de clic, quand vous en avez besoin.</p>

    <div class="social-buttons">
  <!-- Google -->
<a class="social-btn" href="{{ route('oauth.redirect', ['provider' => 'google']) }}">
  <img src="/images/Googleicon.jpg" alt="Google"> Continuer avec Google
</a>

<!-- Facebook -->
<a class="social-btn" href="{{ route('oauth.redirect', ['provider' => 'facebook']) }}">
  <img src="/images/fb.png" alt="Facebook"> Continuer avec Facebook
</a>

</div>


    <div class="divider"><span>ou</span></div>

    <form method="POST" action="{{ route('register') }}">
      @csrf

      <div>
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required placeholder="">
      </div>

      <div>
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" required placeholder="">
      </div>

      <div>
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" required placeholder="">
      </div>

      <div>
        <label for="telephone">Téléphone</label>
        <input type="text" id="telephone" name="telephone" required placeholder="">
      </div>

      <div>
        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password" required placeholder="Au moins 8 caractères">
      </div>

      <div>
        <label for="password_confirmation">Confirmation du mot de passe</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="">
      </div>

      <div class="role-label">Rôle</div>
      <div class="role-selection">
        <label><input type="radio" name="role" value="artisan" required> Artisan</label>
        <label><input type="radio" name="role" value="client" required> Client</label>
      </div>

      <!-- Zone d’intervention HIDDEN -->
      <input type="hidden" name="zone_intervention" value="">

      <button type="submit" class="submit-btn">CRÉER UN COMPTE</button>

      <div class="login-link">
        Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>