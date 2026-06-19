<?php
// dashboard.php — Gestion complète des stagiaires (CRUD)

require_once __DIR__ . '/config.php';
requireLogin();

$userId = (int)($_SESSION['user_id'] ?? 0);

function validate_regex(string $value, string $pattern, string $error): ?string
{
    if (!preg_match($pattern, $value)) {
        return $error;
    }
    return null;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) add_trainee
    if (isset($_POST['add_trainee'])) {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $promo = trim($_POST['promo'] ?? '');
        $filiere = trim($_POST['filiere'] ?? '');
        $numero_cin = trim($_POST['numero_cin'] ?? '');

        // Regex (serveur)
        // - nom/prenom : lettres + espaces + tirets (min 2)
        // - promo : 4 chiffres ou ex: 2024-2025 (simple)
        // - filiere : lettres + espaces (min 2)
        // - CIN : chiffres/alphanumériques longueur 6-20
        if ($nom === '') $errors[] = 'Le nom est requis.';
        else {
            $e = validate_regex($nom, '/^[A-Za-zÀ-ÖØ-öø-ÿ\- ]{2,100}$/u', 'Nom invalide.');
            if ($e) $errors[] = $e;
        }

        if ($prenom === '') $errors[] = 'Le prénom est requis.';
        else {
            $e = validate_regex($prenom, '/^[A-Za-zÀ-ÖØ-öø-ÿ\- ]{2,100}$/u', 'Prénom invalide.');
            if ($e) $errors[] = $e;
        }

        if ($promo === '') $errors[] = 'La promo est requise.';
        else {
            $e = validate_regex($promo, '/^(\d{4}(?:-\d{4})?)$/', 'Promo invalide.');
            if ($e) $errors[] = $e;
        }

        if ($filiere === '') $errors[] = 'La filière est requise.';
        else {
            $e = validate_regex($filiere, '/^[A-Za-zÀ-ÖØ-öø-ÿ\- ]{2,100}$/u', 'Filière invalide.');
            if ($e) $errors[] = $e;
        }

        if ($numero_cin === '') $errors[] = 'Le numéro CIN est requis.';
        else {
            $e = validate_regex($numero_cin, '/^[A-Za-z0-9]{6,20}$/', 'Numéro CIN invalide.');
            if ($e) $errors[] = $e;
        }

        if (empty($errors)) {
            // INSERT préparé
            try {
                $stmt = $pdo->prepare('INSERT INTO trainees (user_id, nom, prenom, promo, filiere, numero_cin) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$userId, $nom, $prenom, $promo, $filiere, $numero_cin]);
                redirect('dashboard.php');
            } catch (PDOException $ex) {
                // Contrôle unique CIN (si déjà existant)
                $errors[] = 'Un stagiaire avec ce numéro CIN existe déjà.';
            }
        }
    }

    // 2) edit_trainee
    if (isset($_POST['edit_trainee'])) {
        $traineeId = (int)($_POST['trainee_id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $promo = trim($_POST['promo'] ?? '');
        $filiere = trim($_POST['filiere'] ?? '');
        $numero_cin = trim($_POST['numero_cin'] ?? '');

        if ($traineeId <= 0) {
            $errors[] = 'Identifiant invalide.';
        }

        if ($nom === '') $errors[] = 'Le nom est requis.';
        else {
            $e = validate_regex($nom, '/^[A-Za-zÀ-ÖØ-öø-ÿ\- ]{2,100}$/u', 'Nom invalide.');
            if ($e) $errors[] = $e;
        }

        if ($prenom === '') $errors[] = 'Le prénom est requis.';
        else {
            $e = validate_regex($prenom, '/^[A-Za-zÀ-ÖØ-öø-ÿ\- ]{2,100}$/u', 'Prénom invalide.');
            if ($e) $errors[] = $e;
        }

        if ($promo === '') $errors[] = 'La promo est requise.';
        else {
            $e = validate_regex($promo, '/^(\d{4}(?:-\d{4})?)$/', 'Promo invalide.');
            if ($e) $errors[] = $e;
        }

        if ($filiere === '') $errors[] = 'La filière est requise.';
        else {
            $e = validate_regex($filiere, '/^[A-Za-zÀ-ÖØ-öø-ÿ\- ]{2,100}$/u', 'Filière invalide.');
            if ($e) $errors[] = $e;
        }

        if ($numero_cin === '') $errors[] = 'Le numéro CIN est requis.';
        else {
            $e = validate_regex($numero_cin, '/^[A-Za-z0-9]{6,20}$/', 'Numéro CIN invalide.');
            if ($e) $errors[] = $e;
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare('UPDATE trainees SET nom=?, prenom=?, promo=?, filiere=?, numero_cin=? WHERE id=? AND user_id=?');
                $stmt->execute([$nom, $prenom, $promo, $filiere, $numero_cin, $traineeId, $userId]);
                redirect('dashboard.php');
            } catch (PDOException $ex) {
                $errors[] = 'Numéro CIN déjà utilisé.';
            }
        }
    }

    // 3) delete_trainee
    if (isset($_POST['delete_trainee'])) {
        $traineeId = (int)($_POST['trainee_id'] ?? 0);
        if ($traineeId > 0) {
            $stmt = $pdo->prepare('DELETE FROM trainees WHERE id=? AND user_id=?');
            $stmt->execute([$traineeId, $userId]);
        }
        redirect('dashboard.php');
    }
}

// Récupération des stagiaires
$stmt = $pdo->prepare('SELECT * FROM trainees WHERE user_id=? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$trainees = $stmt->fetchAll();
$totalTrainees = count($trainees);

?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Stagiaires — Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dashboard">
    <a class="logout" href="logout.php">Déconnexion</a>

    <h1>Bonjour, <?= secure($_SESSION['user_name'] ?? '') ?></h1>

    <div class="stats">
        <div class="stat-card">
            <h3>Total stagiaires</h3>
            <div style="font-size: 28px; font-weight: bold;"><?= (int)$totalTrainees ?></div>
        </div>
        <div class="stat-card">
            <h3>Fiches</h3>
            <div style="font-size: 28px; font-weight: bold;">—</div>
        </div>
        <div class="stat-card">
            <h3>Statut</h3>
            <div style="font-size: 28px; font-weight: bold;">—</div>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert error" style="margin-top:20px;">
            <?php foreach ($errors as $error): ?>
                <div>- <?= secure($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2 style="margin-top:0;">Ajouter un stagiaire</h2>
        <form method="post" action="dashboard.php">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <div style="flex:1; min-width: 180px;">
                    <label>Nom</label>
                    <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="nom" required>
                </div>
                <div style="flex:1; min-width: 180px;">
                    <label>Prénom</label>
                    <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="prenom" required>
                </div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
                <div style="flex:1; min-width: 180px;">
                    <label>Promo</label>
                    <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="promo" placeholder="ex: 2024-2025" required>
                </div>
                <div style="flex:1; min-width: 180px;">
                    <label>Filière</label>
                    <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="filiere" required>
                </div>
            </div>

            <div style="margin-top:10px;">
                <label>Numéro CIN</label>
                <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="numero_cin" required>
            </div>

            <button class="edit-btn" style="margin-top:14px; width:auto; float:right;" type="submit" name="add_trainee" value="1">Ajouter</button>
        </form>
        <div style="clear:both;"></div>
    </div>

    <div class="card">
        <h2 style="margin-top:0;">Liste des stagiaires</h2>

        <?php if (empty($trainees)): ?>
            <div class="empty">Aucun stagiaire pour le moment.</div>
        <?php else: ?>
            <?php foreach ($trainees as $t):
                $traineeId = (int)$t['id'];
            ?>

            <div class="task">
                <!-- Affichage réduit (liste) -->
                <div class="task-row">
                    <div class="task-main">
                        <div><strong>Nom:</strong> <?= secure($t['nom']) ?></div>
                        <div><strong>Prénom:</strong> <?= secure($t['prenom']) ?></div>
                        <div><strong>Promo:</strong> <?= secure($t['promo']) ?></div>
                        <div><strong>Filière:</strong> <?= secure($t['filiere']) ?></div>
                        <div><strong>CIN:</strong> <?= secure($t['numero_cin']) ?></div>
                    </div>

                    <div class="task-actions">
                        <button class="edit-btn" type="button" onclick="document.getElementById('edit-form-<?= $traineeId ?>').style.display='block';">Modifier</button>
                    </div>
                </div>

                <!-- Fenêtre / zone de modification (sur demande) -->
                <div id="edit-form-<?= $traineeId ?>" class="edit-modal" style="display:none;">
                    <form method="post" action="dashboard.php">
                        <input type="hidden" name="trainee_id" value="<?= $traineeId ?>">

                        <div style="display:flex; gap:10px; flex-wrap:wrap;">
                            <div style="flex:1; min-width: 180px;">
                                <label>Nom</label>
                                <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="nom" value="<?= secure($t['nom']) ?>" required>
                            </div>
                            <div style="flex:1; min-width: 180px;">
                                <label>Prénom</label>
                                <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="prenom" value="<?= secure($t['prenom']) ?>" required>
                            </div>
                        </div>

                        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
                            <div style="flex:1; min-width: 180px;">
                                <label>Promo</label>
                                <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="promo" value="<?= secure($t['promo']) ?>" required>
                            </div>
                            <div style="flex:1; min-width: 180px;">
                                <label>Filière</label>
                                <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="filiere" value="<?= secure($t['filiere']) ?>" required>
                            </div>
                        </div>

                        <div style="margin-top:10px;">
                            <label>Numéro CIN</label>
                            <input style="width:100%; padding:12px; border:1px solid #dbe3f3; border-radius:8px;" type="text" name="numero_cin" value="<?= secure($t['numero_cin']) ?>" required>
                        </div>

                        <div class="modal-actions">
                            <button class="edit-btn" type="submit" name="edit_trainee" value="1">Enregistrer</button>
                            <button class="delete-btn" type="button" onclick="document.getElementById('edit-form-<?= $traineeId ?>').style.display='none';">Fermer</button>
                        </div>
                    </form>
                </div>

                <!-- Suppression -->
                <form method="post" action="dashboard.php" class="delete-form">
                    <input type="hidden" name="trainee_id" value="<?= $traineeId ?>">
                    <button class="delete-btn" type="submit" name="delete_trainee" value="1" onclick="return confirm('Supprimer ce stagiaire ?')">Supprimer</button>
                </form>

                <div style="clear:both;"></div>
            </div>

            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>


