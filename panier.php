<?php
session_start();
require 'config_connection.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: connection.php');
    exit();
}

$user_id = $_SESSION['user']['id'];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Suppression d'un produit du panier
    if (isset($_POST['supprimer'])) {
        $cart_id = intval($_POST['cart_id']);
        $stmt = $pdo->prepare("DELETE FROM Cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cart_id, $user_id]);
    }
    // Mise à jour de la quantité d'un produit
    if (isset($_POST['mettre_a_jour'])) {
        $cart_id = intval($_POST['cart_id']);
        $quantite = intval($_POST['quantite']);
        if ($quantite > 0) {
            $stmt = $pdo->prepare("UPDATE Cart SET quantite = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$quantite, $cart_id, $user_id]);
        }
    }
}

// Récupérer les produits du panier en joignant les informations du produit
$stmt = $pdo->prepare("SELECT c.id as cart_id, c.quantite, p.*
                       FROM Cart c 
                       JOIN Products p ON c.produit_id = p.id 
                       WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

// Calculer le montant total du panier
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['prix'] * $item['quantite'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        .actions form {
            display: inline;
        }
        .btn {
            background: #1d3557;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            margin: 2px;
        }
        .btn:hover {
            background: #457b9d;
        }
        .total {
            text-align: right;
            font-size: 1.2em;
            margin-top: 20px;
        }
        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }
        a.btn.checkout {
            background: #e63946;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
        }
        a.btn.checkout:hover {
            background: #d62828;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    
    <div class="container">
        <h1>Mon Panier</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty">Votre panier est vide.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td>
                                <?php if (!empty($item['image'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($item['image']) ?>" alt="Image produit" style="width:50px;height:50px;">
                                <?php else: ?>
                                    <div style="background:#ddd;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">Pas d'image</div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($item['nom']) ?></td>
                            <td><?= number_format($item['prix'], 2) ?> €</td>
                            <td>
                                <form method="POST" style="display:inline-block;">
                                    <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                    <input type="number" name="quantite" value="<?= $item['quantite'] ?>" min="1" style="width:50px;">
                                    <button type="submit" name="mettre_a_jour" class="btn">Mettre à jour</button>
                                </form>
                            </td>
                            <td><?= number_format($item['prix'] * $item['quantite'], 2) ?> €</td>
                            <td class="actions">
                                <form method="POST">
                                    <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                    <button type="submit" name="supprimer" class="btn">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="total">
                Total: <strong><?= number_format($total, 2) ?> €</strong>
            </div>
            <div style="text-align:right; margin-top:20px;">
                <!-- Bouton pour passer commande (renvoie vers une page de commande) -->
                <a href="commande.php" class="btn checkout">Passer la commande</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
