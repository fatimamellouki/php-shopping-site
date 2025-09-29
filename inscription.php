<?php
session_start();
require 'config_connection.php';

$errors = [];
$success = false;
$nom = $prenom = $email  = $genre = $telephone = $adresse = $role = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $genre = $_POST['genre'] ?? '';
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);
    $role = $_POST['role'] ?? 'client'; // Valeur par défaut
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];

    // Validation
    if (empty($nom)) $errors['nom'] = "Le nom est obligatoire";
    if (empty($prenom)) $errors['prenom'] = "Le prénom est obligatoire";
    
    if (empty($email)) {
        $errors['email'] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email invalide";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM Users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors['email'] = "Cet email existe déjà";
    }

    if (!in_array($genre, ['Homme', 'Femme'])) $errors['genre'] = "Genre invalide";
   // Validation du rôle
    $allowed_roles = ['client', 'responsable'];
    $role = $_POST['role'] ?? 'client'; 
    if (!in_array($role, $allowed_roles)) {
        $errors['role']="role invalide";
     $role = 'client'; // Valeur par défaut si non valide
     }
    if (strlen($mot_de_passe) < 8 
        || !preg_match('/[A-Z]/', $mot_de_passe)
        || !preg_match('/[0-9]/', $mot_de_passe)
        || !preg_match('/[\W]/', $mot_de_passe)) {
        $errors['mot_de_passe'] = "Le mot de passe doit contenir : 8 caractères minimum, 1 majuscule, 1 chiffre et 1 caractère spécial";
    } elseif ($mot_de_passe !== $confirmation) {
        $errors['confirmation'] = "Les mots de passe ne correspondent pas";
    }

    // Inscription si aucune erreur
    if (empty($errors)) {
        $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO Users 
                                  (nom, prenom, email, genre, mot_de_passe, telephone, adresse, role) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $nom,
                $prenom,
                $email,
                $genre,
                $hashed_password,
                $telephone,
                $adresse,
                $role
            ]);
            
            $success = true;
            // Réinitialisation après succès
            $nom = $prenom = $email = $genre = $telephone = $adresse = '';
        } catch (PDOException $e) {
            $errors['database'] = "Erreur technique : ".$e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            padding-top: 80px;
        }
        .form-container {
            max-width: 700px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        
        .form-title {
            text-align: center;
            color: #1d3557;
            margin-bottom: 30px;
            font-size: 2rem;
            position: relative;
        }
        
        .form-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 20%;
            height: 3px;
            background: #e63946;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }
        
        .form-group {
            margin-bottom: 10px;
        }
        
        .form-group.full-width {
            grid-column: span 2;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color:#1d3557;
            font-weight: 500;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color:  #a8dadc;
            box-shadow: 0 0 0 3px rgba(168, 218, 220, 0.3);
            outline: none;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .radio-option input {
            width: auto;
        }
        
        .role-selector {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        button[type="submit"] {
            background: rgb(206, 60, 20);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s, transform 0.2s;
            width: 100%;
            margin-top: 10px;
        }
        
        button[type="submit"]:hover {
            background: rgb(242, 128, 96);
            transform: translateY(-2px);
        }
        
        .error {
            color: #e63946;
            font-size: 0.85rem;
            margin-top: 5px;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-group.full-width {
                grid-column: span 1;
            }
        }
    </style>
</head>
<body>
   <?php include('header.php')?>
    <div class="form-container">
        <h1 class="form-title">Inscription</h1>
        
        <?php if ($success): ?>
            <div class="success-message">
                Inscription réussie ! Bienvenue parmi nous.
            </div>
        <?php endif; ?>
        
        <form method="POST" class="form-grid">
          
            <!-- Informations personnelles -->
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" >
                <?php if (isset($errors['nom'])): ?>
                    <div class="error"><?= $errors['nom'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" >
                <?php if (isset($errors['prenom'])): ?>
                    <div class="error"><?= $errors['prenom'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group full-width">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" >
                <?php if (isset($errors['email'])): ?>
                    <div class="error"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe *</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>
                <small class="password-hint">8 caractères min, 1 majuscule, 1 chiffre, 1 caractère spécial</small>
                <?php if (isset($errors['mot_de_passe'])): ?>
                    <div class="error"><?= $errors['mot_de_passe'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="confirmation">Confirmation *</label>
                <input type="password" id="confirmation" name="confirmation" required>
                <?php if (isset($errors['confirmation'])): ?>
                    <div class="error"><?= $errors['confirmation'] ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Genre *</label>
                <div class="radio-group">
                    <label class="radio-option">
                        <input type="radio" name="genre" value="Homme" <?= $genre === 'Homme' ? 'checked' : '' ?> >
                        Homme
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="genre" value="Femme" <?= $genre === 'Femme' ? 'checked' : '' ?>>
                        Femme
                    </label>
                </div>
                <?php if (isset($errors['genre'])): ?>
                    <div class="error"><?= $errors['genre'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($telephone) ?>">
            </div>
            
            <div class="form-group full-width">
                <label for="adresse">Adresse</label>
                <textarea id="adresse" name="adresse" ><?= htmlspecialchars($adresse) ?></textarea>
            </div>
            
           
            <!-- Section Type de Compte -->
           <div class="form-group full-width role-selector">
                   <label for="role">Type de compte *</label>
                <select id="role" name="role" class="form-control" >
                    <option value="" disabled selected>Sélectionnez...</option>
                    <option value="client" <?= ($role === 'client') ? 'selected' : '' ?>>Client - Je veux acheter des produits</option>
                    <option value="responsable" <?= ($role === 'responsable') ? 'selected' : '' ?>>Responsable - Je veux gérer une catégorie</option>
                </select>
           </div>
            
            <div class="form-group full-width">
                <button type="submit">S'inscrire</button>
            </div>
        </form>
    </div>
</body>
</html>