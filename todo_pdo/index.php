<?php
// index.php — Connexion / authentification
require_once __DIR__ . '/config.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$messageSuccess = isset($_GET['success']) ? $_GET['success'] : null;
$loginError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $loginError = 'Email et mot de passe requis.';
    } else {
        // Vérification email + mot de passe (SELECT préparé)
        $stmt = $pdo->prepare('SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Stockage session
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            redirect('dashboard.php');
        }

        $loginError = 'Email ou mot de passe incorrect.';
    }
}

?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List Pro — Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-box">
    <h1>To-Do List Pro</h1>
    <h2>Connexion</h2>

    <?php if ($messageSuccess): ?>
        <div class="alert success">Compte créé avec succès. Connectez-vous !</div>
    <?php endif; ?>

    <?php if ($loginError): ?>
        <div class="alert error"><?= secure($loginError) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required>

        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Se connecter</button>
    </form>

    <h2 style="margin-top: 18px;">
        <a href="register.php" style="color:#2563eb; text-decoration:none;">Créer un compte</a>
    </h2>
</div>
</body>
</html>

