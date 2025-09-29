<?php
session_start();
require_once 'config_connection.php'; // contient $pdo

$errors = [];
$success = false;
$token = $_GET['token'] ?? '';

if (!$token) {
    die("Lien invalide.");
}
                                                
// Étape 1 : Vérifier que le token est valide
$stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()");
$stmt->execute([$token]);
$reset = $stmt->fetch();

if (!$reset) {
    die("Lien expiré ou invalide.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Étape 2 : Validation
    if (strlen($password) < 8 
        || !preg_match('/[A-Z]/', $password)
        || !preg_match('/[0-9]/', $password)
        || !preg_match('/[\W]/', $password)) {
        $errors['password'] = "Le mot de passe doit contenir : 8 caractères minimum, 1 majuscule, 1 chiffre et 1 caractère spécial";
    } 

    if ($password !== $confirm_password) {
        $errors['confirm'] = "Les mots de passe ne correspondent pas.";
    }

    // Étape 3 : Mise à jour du mot de passe
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET mot_de_passe = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $reset['user_id']]);

        // Supprimer le token après utilisation
        $stmt = $pdo->prepare("DELETE FROM password_resets WHERE id = ?");
        $stmt->execute([$reset['id']]);

        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialisation du mot de passe</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: auto; }
        .error { color: red; }
        .success { color: green; }
        input, button { padding: 8px; width: 100%; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Réinitialiser votre mot de passe</h2>

<?php if ($success): ?>
    <p class="success">Votre mot de passe a été réinitialisé avec succès ! Vous pouvez maintenant <a href="connection.php">vous connecter</a>.</p>
<?php else: ?>
    <form method="post">
        <label for="password">Nouveau mot de passe :</label>
        <input type="password" name="password" id="password" required>
        <?php if (isset($errors['password'])): ?>
            <p class="error"><?= $errors['password'] ?></p>
        <?php endif; ?>

        <label for="confirm_password">Confirmer le mot de passe :</label>
        <input type="password" name="confirm_password" id="confirm_password" required>
        <?php if (isset($errors['confirm'])): ?>
            <p class="error"><?= $errors['confirm'] ?></p>
        <?php endif; ?>

        <button type="submit">Réinitialiser le mot de passe</button>
    </form>
<?php endif; ?>

</body>
</html>
