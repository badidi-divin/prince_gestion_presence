<?php
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/inscription.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription | Grandour - Gestion de Présence</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #002B5B, #0066A2);
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .register-container {
      background-color: #ffffff;
      padding: 40px 30px;
      border-radius: 18px;
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 450px;
    }

    .register-logo {
      display: flex;
      justify-content: center;
      margin-bottom: 20px;
    }

    .register-logo img {
      height: 60px;
    }

    .register-title {
      text-align: center;
      font-size: 22px;
      font-weight: bold;
      color: #002B5B;
      margin-bottom: 25px;
    }

    .form-group {
      position: relative;
      margin-bottom: 20px;
    }

    .form-group i {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: #888;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px 12px 12px 42px;
      font-size: 15px;
    }

    .btn-register {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      background-color: #002B5B;
      color: white;
      border: none;
      border-radius: 30px;
      transition: background 0.3s;
    }

    .btn-register:hover {
      background-color: #001f3a;
    }

    .login-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #0056b3;
      font-weight: 500;
      text-decoration: none;
    }

    .login-link:hover {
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

<div class="register-container">
  <div class="register-logo">
    Gestion des Journaliers
  </div>

  <div class="register-title">
    <i class="bi bi-person-plus-fill me-1"></i>Créer un compte utilisateur
  </div>

  <form method="post" action="">
    <div class="form-group">
      <i class="bi bi-person-circle"></i>
      <input type="text" name="nom" class="form-control" placeholder="Nom d'utilisateur" required>
    </div>

    <div class="form-group">
      <i class="bi bi-shield-lock-fill"></i>
      <input type="password" name="password" class="form-control" placeholder="Mot de passe sécurisé" required>
    </div>

    <button type="submit" class="btn btn-register" name="formconnect">
      <i class="bi bi-check-circle me-2"></i>Créer un compte
    </button>

    <a href="connexion.php" class="login-link">Déjà inscrit ? Se connecter</a>
  </form>

  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
