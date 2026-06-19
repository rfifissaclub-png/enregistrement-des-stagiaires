<?php
// config.php — Connexion PDO + session + fonctions utilitaires

session_start();

// Connexion PDO (MySQL)
$host = 'localhost';
$dbname = 'todo_pdo_app';
$user = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // En prod, ne pas afficher les détails : garder un message générique
    die('Erreur de connexion à la base de données.');
}

// Protection XSS
function secure($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Redirection HTTP
function redirect($page)
{
    header('Location: ' . $page);
    exit();
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        redirect('index.php');
    }
}

