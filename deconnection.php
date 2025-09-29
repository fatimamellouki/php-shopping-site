<?php
session_start();

// Détruire toutes les variables de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Optionnel : supprimer le cookie de session (si nécessaire)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Rediriger l'utilisateur vers la page de connexion (ou l'accueil)
header("Location: connection.php");
exit;
?>
