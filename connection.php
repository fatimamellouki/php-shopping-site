<?php
session_start();
require 'config_connection.php';

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validation
    if (empty($email)) {
        $errors['email'] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email invalide";
    }

    if (empty($password)) {
        $errors['password'] = "Le mot de passe est obligatoire";
    }

    // Si aucune erreur, vérifier les identifiants
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id, nom, prenom, mot_de_passe, role FROM Users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
       if($user){
          if ($user && password_verify($password, $user['mot_de_passe'])) {
            // Connexion réussie
            $_SESSION['user'] =[
             'id' => $user['id'],
             'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'role'=> $user['role']
            ];
            // Redirection selon le rôle
            header('Location: homme.php');
            exit();
          } else {
            $errors['login_passe'] = "mot de passe incorrect";
           }}
        else{
            $errors['login_email'] = "Aucun compte associé à cet email";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        :root {
            --primary-color: #e63946;
            --secondary-color: #f1faee;
            --dark-color: #1d3557;
            --light-color: #a8dadc;
        }
        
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
        
      
        /* Conteneur de connexion */
        .login-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .login-title {
            color: var(--dark-color);
            margin-bottom: 30px;
            font-size: 2rem;
            position: relative;
        }
        
        .login-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--primary-color);
        }
        
        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-color);
            font-weight: 500;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }
        
        input:focus {
            border-color: var(--light-color);
            box-shadow: 0 0 0 3px rgba(168, 218, 220, 0.3);
            outline: none;
        }
        
        .login-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s, transform 0.2s;
            width: 100%;
        }
        
        .login-btn:hover {
            background: #c1121f;
            transform: translateY(-2px);
        }
        
        .error {
            color: var(--primary-color);
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
        }
        
        .login-links {
            margin-top: 20px;
            text-align: center;
        }
        
        .login-links a {
            color: var(--dark-color);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .login-links a:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                padding: 30px 20px;
                margin: 20px;
            }
        }
    </style>
</head>
<body>
<?php include('header.php')?>
    <div class="login-container">
        <h1 class="login-title">Connexion</h1>
        
        <?php if (isset($errors['login_email'])): ?>
            <div class="error" style="margin-bottom: 20px; text-align: center;"><?= $errors['login_email'] ?></div>
        <?php endif; ?>
        <?php if (isset($errors['login_passe'])): ?>
            <div class="error" style="margin-bottom: 20px; text-align: center;"><?= $errors['login_passe'] ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <span class="error"><?= $errors['email'] ?></span>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe *</label>
                <input type="password" id="password" name="password" required>
                <?php if (isset($errors['password'])): ?>
                    <span class="error"><?= $errors['password'] ?></span>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="login-btn">Se connecter</button>
            
            <div class="login-links">
                <a href="mot-de-passe-oublie.php">Mot de passe oublié ?</a>
                <span> | </span>
                <a href="inscription.php">Créer un compte</a>
            </div>
        </form>
    </div>
</body>
</html>