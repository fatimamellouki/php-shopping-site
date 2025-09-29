<?php
session_start();
require 'config_connection.php'; // contient $pdo = new PDO(...);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Adresse email invalide";
    } else {
        // Vérifie si l'utilisateur existe
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $userId = $user['id'];
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', time() + 3600); // expire dans 1h

            // Enregistre le token
            $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $token, $expiresAt]);

            // Envoie de l'email (ici, affiché à l'écran pour test)
            $resetLink = "http://localhost/shopping/reinitialiser-mot-de-passe.php?token=$token";
            $success = true;

            // En production tu utiliserais mail() :
           // mail($email, "Réinitialisation du mot de passe", "Clique sur ce lien : $resetLink");
        } else {
            $errors['email'] = "Aucun compte trouvé avec cet email";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: auto; }
        .error { color: red; }
        .success { color: green; }
        input[type="email"], button { padding: 8px; width: 100%; margin-top: 10px; }
    </style>
</head>
<body>

<h2>Mot de passe oublié</h2>

<?php if ($success): ?>
    <p class="success">Un lien de réinitialisation a été envoyé à votre adresse email.</p>
    <p><strong>Lien de test :</strong> <a href="<?= htmlspecialchars($resetLink) ?>"><?= $resetLink ?></a></p>
<?php else: ?>
    <form method="post">
        <label for="email">Votre adresse email :</label>
        <input type="email" name="email" id="email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">

        <?php if (isset($errors['email'])): ?>
            <p class="error"><?= $errors['email'] ?></p>
        <?php endif; ?>

        <button type="submit">Envoyer le lien</button>
    </form>
<?php endif; ?>

</body>
</html>
