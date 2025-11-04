<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accès à votre compte</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans:wght@300;400&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Open Sans', sans-serif;
            background-color: white;
            height: 100vh;
            overflow: hidden;
        }
        .container {
            display: flex;
            height: 100%;
            padding: 20px;
            box-sizing: border-box;
        }
        .left {
            width: 45%;
            background: url('/images/q.jpg') no-repeat center center;
            background-size: cover;
            margin-right: 20px; /* white space around the picture */
        }
        .right {
            width: 55%;
            padding: 40px 60px; /* moved right */
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-sizing: border-box;
        }
        h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .subtitle {
            font-size: 18px;
            font-weight: 300;
            margin-bottom: 25px;
            max-width: 480px;
        }
       /* Social row */
.social-buttons{
  display:flex;
  gap:12px;
  margin:6px 0 10px;
  width:520px;        /* ← match divider + form */
  max-width:100%;     /* ← don’t overflow on smaller screens */
}

@media (max-width: 768px) {
  .social-buttons {
    flex-direction: column;
    gap: 12px;
    width: 100%;      /* ← full width on mobile */
  }
}


.social-btn{
  flex:1;
  display:flex;
  align-items:center;
  justify-content:center;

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
  margin-right: 10px;
}

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            width: 520px;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #ccc;
        }
        .divider span {
            margin: 0 10px;
            color: #555;
            font-size: 14px;
        }
        form {
            display: flex;
            flex-direction: column;
            width: 520px;
            gap: 20px;
        }
        form label {
            font-size: 20px;
            font-weight: 400;
            margin-bottom: 4px;
        }
        form input[type="text"],
        form input[type="email"],
        form input[type="password"] {
            padding: 12px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #ccc;
            outline: none;
        }
        form input[type="text"]:focus,
        form input[type="email"]:focus,
        form input[type="password"]:focus {
            border-color: #888;
        }
         .remember-row {
    display:flex; justify-content:space-between; align-items:center; font-size:16px;
  }
  .remember-row label {
    display:flex; align-items:center; gap:8px; font-weight:normal;
  }
  .remember-row input[type="checkbox"]{
    width:16px; height:16px; accent-color:#0F2A4A;
  }
  .remember-row .forgot-link{
  text-decoration:none;      /* no underline */
  color:#1f2937;
}
.remember-row .forgot-link:hover{
  text-decoration:none;      /* keep it off on hover too */
}
.remember-label input[type="checkbox"]{
  width:16px;height:16px;margin-right:6px; accent-color:#0F2A4A;
}

  .remember-row a { text-decoration: underline; }   /* underline the link */
        .submit-btn {
            padding: 12px;
            background: #3F71AC;
            color: white;
            font-weight: bold;
            font-size: 16px;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .bottom-link {
            font-size: 16px;
            margin-top: 10px;
        }
        .bottom-link a {
            font-weight: bold;
            color: black;
            text-decoration: none;
        }
        
      @media (max-width: 768px) {
  .container {
    flex-direction: column;
    height: auto;
    padding: 0;
    margin-top: -25px;
  }

  .left {
    background: none;
    height: auto;
    margin: 0;
  }
  .left img {
    display: block;
  }
  .right {
    width: 100%;
    padding: 20px;
  }

  h1 {
    font-size: 28px;
  }

  .subtitle {
    font-size: 16px;
    margin-bottom: 20px;
  }

  .social-buttons {
    flex-direction: column;
    gap: 12px;
  }

  .social-buttons button {
    width: 100%;
  }

  .divider {
    width: 100%;
  }

  form {
    width: 100%;
  }

  .remember-row {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }

  .submit-btn {
    font-size: 16px;
    padding: 10px;
  }

  .bottom-link {
    font-size: 16px;
    text-align: center;
  }
}

    </style>
</head>
<body>
<div class="container">
    <div class="left"></div>
    <div class="right">
        <h1>Accès à votre compte</h1>
        <p class="subtitle">Retrouvez vos artisans et services préférés en un clic.</p>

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

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <label for="email">Adresse e-mail</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div>
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" placeholder="min 8 caractères" required>

            </div>

            <!-- inside the form, replace the old remember row with: -->
<div class="remember-row">
  <label for="remember" class="remember-label">
    <input type="checkbox" id="remember" name="remember" value="1">
    Rester connecté
  </label>
  <a class="forgot-link" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
</div>


            <button type="submit" class="submit-btn">SE CONNECTER</button>

            <div class="bottom-link">
                Pas encore inscrit ? <a href="{{ route('register') }}">Créer un compte</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>