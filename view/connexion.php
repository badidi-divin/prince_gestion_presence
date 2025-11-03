<?php 
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/authentification.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion | Beky - Gestion de Personnels</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #002B5B, #0066A2);
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .login-container {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 420px;
    }

    .login-logo {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .login-logo img {
      height: 60px;
    }

    .login-title {
      font-size: 22px;
      font-weight: 600;
      text-align: center;
      color: #002B5B;
      margin-bottom: 25px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
    }

    .form-group {
      position: relative;
      margin-bottom: 20px;
    }

    .form-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
    }

    .form-group input {
      padding-left: 40px;
    }

    .btn-login {
      background-color: #002B5B;
      color: #fff;
      padding: 12px;
      border-radius: 30px;
      font-weight: bold;
      transition: all 0.3s;
    }

    .btn-login:hover {
      background-color: #001F3F;
    }

    .text-register {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
    }

    .text-register a {
      color: #0056b3;
      text-decoration: none;
    }

    .text-register a:hover {
      text-decoration: underline;
    }

    .error-message {
      color: red;
      text-align: center;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-logo">
      Gestion des Presences <!-- Remplace par le bon chemin -->
  </div>
  <div class="login-title">Connexion</div>

  <form method="post" action="">
    <div class="form-group">
      <i class="bi bi-person-fill"></i>
      <input type="text" name="nom" class="form-control" placeholder="Nom d'utilisateur" required>
    </div>

    <div class="form-group">
      <i class="bi bi-lock-fill"></i>
      <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
    </div>

    <button type="submit" class="btn btn-login w-100" name="formconnect">
      <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
    </button>

    <div class="text-register">
      Pas encore de compte ? <a href="inscription.php">Créer un compte</a>
    </div>
  </form>

  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
