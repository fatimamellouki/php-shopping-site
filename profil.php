<?php
session_start();
require 'config_connection.php';

// Rediriger si non connecté
if (!isset($_SESSION['user']['id'])) {
    header('Location: homme.php');
    exit();
}

// Récupérer les infos utilisateur
$stmt = $pdo->prepare("SELECT * FROM Users WHERE id = ?");
$stmt->execute([$_SESSION['user']['id']]);
$user = $stmt->fetch();

$errors = [];
$success = false;

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $genre = $_POST['genre'] ?? '';
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);
    $passeword=$_POST['mot_de_passe'];
    // Validation
    if (empty($nom)) $errors['nom'] = "Le nom est obligatoire";
    if (empty($prenom)) $errors['prenom'] = "Le prénom est obligatoire";
    
    if (empty($email)) {
        $errors['email'] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email invalide";
    } elseif ($email !== $user['email']) {
        $stmt = $pdo->prepare("SELECT id FROM Users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors['email'] = "Cet email est déjà utilisé";
    }
    if(!empty($passeword)){
       if (strlen($passeword) < 8 
    || !preg_match('/[A-Z]/', $passeword)
    || !preg_match('/[0-9]/', $passeword)
    || !preg_match('/[\W]/', $passeword)) {
    $errors['mot_de_passe'] = "Le mot de passe doit contenir : 8 caractères minimum, 1 majuscule, 1 chiffre et 1 caractère spécial";
     }else{
     $hashedPassword = password_hash($passeword, PASSWORD_DEFAULT);
     }}
    if (!in_array($genre, ['Homme', 'Femme'])) $errors['genre'] = "Genre invalide";

    // Mise à jour si aucune erreur
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE Users 
                             SET nom = ?, prenom = ?, email = ?, genre = ?, telephone = ?, adresse = ?, mot_de_passe = ?
                             WHERE id = ?");
        $stmt->execute([$nom, $prenom, $email, $genre, $telephone, $adresse,$hashedPassword,  $_SESSION['user']['id']]);
        
        $success = true;
        // Rafraîchir les données
        $stmt = $pdo->prepare("SELECT * FROM Users WHERE id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
        $user = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil</title>
    <style>
        :root {
            --primary: #e63946;
            --light: #f1faee;
            --dark: #1d3557;
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        
        .container {
            max-width: 800px;
            margin: 80px auto;
            padding: 20px;
        }
        
        .profile-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--dark);
            margin-right: 20px;
        }
        
        .profile-name {
            font-size: 1.5rem;
            margin: 0;
            color: var(--dark);
        }
        
        .profile-role {
            color: var(--primary);
            font-weight: 500;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--dark);
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .radio-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: opacity 0.3s;
        }
        
        button:hover {
            opacity: 0.9;
        }
        
        .error {
            color: var(--primary);
            font-size: 0.85rem;
            margin-top: 5px;
        }
        
        .success {
            color: #28a745;
            background: #d4edda;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                <?= strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
                </div>
                <div>
                    <h1 class="profile-name"><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></h1>
                    <div class="profile-role"><?= ucfirst($user['role']) ?></div>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="success">Votre profil a été mis à jour avec succès !</div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                    <?php if (isset($errors['nom'])): ?>
                        <div class="error"><?= $errors['nom'] ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                    <?php if (isset($errors['prenom'])): ?>
                        <div class="error"><?= $errors['prenom'] ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <div class="error"><?= $errors['email'] ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group" style="position: relative;">
                    <label for="mot_de_passe">mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" value="" >
                    <span style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;"
                        onclick="togglePasswordVisibility()">
                        👁️
                         </span>
                    <?php if (isset($errors['mot_de_passe'])): ?>
                        <div class="error"><?= $errors['mot_de_passe'] ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Genre</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="genre" value="Homme" <?= $user['genre'] === 'Homme' ? 'checked' : '' ?> required>
                            Homme
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="genre" value="Femme" <?= $user['genre'] === 'Femme' ? 'checked' : '' ?>>
                            Femme
                        </label>
                    </div>
                    <?php if (isset($errors['genre'])): ?>
                        <div class="error"><?= $errors['genre'] ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($user['telephone']) ?>">
                </div>
                
                <div class="form-group">
                    <label for="adresse">Adresse</label>
                    <textarea id="adresse" name="adresse" rows="3"><?= htmlspecialchars($user['adresse']) ?></textarea>
                </div>
                
                <button type="submit">Enregistrer les modifications</button>
            </form>
        </div>
    </div>
    <script>
     function togglePasswordVisibility() {
        const passwordField = document.getElementById('mot_de_passe');
        if (passwordField.type === 'password') {
        passwordField.type = 'text';
        } else {
        passwordField.type = 'password';
        }
        }
</script>
</body>
</html>