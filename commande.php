<?php
session_start();
require 'config_connection.php';

if (!isset($_SESSION['user'])) {
    header('Location: connection.php');
    exit();
}

$user_id = $_SESSION['user']['id'];

// Fonction utilitaire pour récupérer le stock actuel
function getStock($pdo, $produit_id) {
    $stmt = $pdo->prepare("SELECT quantite_stock FROM Products WHERE id = ?");
    $stmt->execute([$produit_id]);
    return $stmt->fetchColumn();
}

// Récupérer les éléments du panier
$stmt = $pdo->prepare("SELECT c.produit_id, c.quantite, p.prix, p.quantite_stock
                       FROM Cart c
                       JOIN Products p ON c.produit_id = p.id
                       WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) {
    die("Votre panier est vide.");
}

// Vérifier que tous les produits ont assez de stock
foreach ($cart_items as $item) {
    if ($item['quantite'] > $item['quantite_stock']) {
        die("Le produit ID {$item['produit_id']} n'a pas assez de stock.");
    }
}

// Calculer le total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['prix'] * $item['quantite'];
}

try {
    $pdo->beginTransaction();

    // Insérer la commande
    $stmt = $pdo->prepare("INSERT INTO Orders (user_id, total) VALUES (?, ?)");
    $stmt->execute([$user_id, $total]);
    $order_id = $pdo->lastInsertId();

    // Préparer les requêtes
    $insertItemStmt = $pdo->prepare("INSERT INTO OrderItems (order_id, produit_id, quantite, prix_unitaire)
                                     VALUES (?, ?, ?, ?)");
    $updateStockStmt = $pdo->prepare("UPDATE Products SET quantite_stock = quantite_stock - ? WHERE id = ?");

    foreach ($cart_items as $item) {
        // Insérer l'article
        $insertItemStmt->execute([
            $order_id,
            $item['produit_id'],
            $item['quantite'],
            $item['prix']
        ]);

        // Mettre à jour le stock
        $updateStockStmt->execute([
            $item['quantite'],
            $item['produit_id']
        ]);
    }

    // Vider le panier
    $stmt = $pdo->prepare("DELETE FROM Cart WHERE user_id = ?");
    $stmt->execute([$user_id]);

    $pdo->commit();
    $success = true;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Erreur lors du traitement de la commande : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande validée</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 40px; }
        .box {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }
        .success { color: green; font-size: 1.3em; }
        a.btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #1d3557;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        a.btn:hover {
            background: #457b9d;
        }
    </style>
</head>
<body>
    <div class="box">
        <?php if (!empty($success)): ?>
            <p class="success">✅ Votre commande a été passée avec succès !</p>
            <a class="btn" href="homme.php">Continuer vos achats</a>
        <?php else: ?>
            <p>❌ Une erreur est survenue.</p>
        <?php endif; ?>
    </div>
</body>
</html>
