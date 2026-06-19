<?php
// register.php — Inscription utilisateur avec validation serveur
require_once __DIR__ . '/config.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des entrées
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validations
    if ($name === '') {
        $errors[] = 'Le nom est requis.';
    }

    if ($email === '') {
        $errors[] = "L'email est requis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email invalide.';
    }

    if ($password === '' || strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }

    // Vérifier si l'email existe déjà (requête préparée)
    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $existing = $stmt->fetch();

        if ($existing) {
            $errors[] = 'Cet email est déjà utilisé.';
        }
    }

    // Si valide : hachage + INSERT
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $hashed]);

        redirect('index.php?success=1');
    }
}

?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List Pro — Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-box">
    <h1>To-Do List Pro</h1>
    <h2>Inscription</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <div>- <?= secure($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="register.php">
        <label for="name">Nom</label>
        <input id="name" name="name" type="text" value="" required>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="" required>

        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" required>

        <label for="confirm_password">Confirmer le mot de passe</label>
        <input id="confirm_password" name="confirm_password" type="password" required>

        <button type="submit">Créer mon compte</button>
    </form>

    <h2 style="margin-top: 18px;">
        <a href="index.php" style="color:#2563eb; text-decoration:none;">J'ai déjà un compte</a>
    </h2>
</div>
</body>
</html>

