<?php
session_start();
require 'config_connection.php';

// Traitement d'ajout au panier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_panier'])) {
    // Vérifier que l'utilisateur est connecté
    if (isset($_SESSION['user'])) {
        $produit_id = intval($_POST['produit_id']);
        $quantite   = intval($_POST['quantite']);
        $user_id    = $_SESSION['user']['id'];

        if ($quantite > 0) {
            // Vérifier si le produit existe déjà dans le panier
            $stmt = $pdo->prepare("SELECT id FROM Cart WHERE user_id = ? AND produit_id = ?");
            $stmt->execute([$user_id, $produit_id]);
            $panier = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($panier) {
                // Mise à jour de la quantité existante
                $stmt = $pdo->prepare("UPDATE Cart SET quantite = quantite + ? WHERE id = ?");
                $stmt->execute([$quantite, $panier['id']]);
            } else {
                // Insertion d'un nouveau produit dans le panier
                $stmt = $pdo->prepare("INSERT INTO Cart (user_id, produit_id, quantite, date_ajout) VALUES (?, ?, ?, NOW())");
                $stmt->execute([$user_id, $produit_id, $quantite]);
            }
            // Rafraîchir la page pour éviter le re-posting du formulaire
            header("Location: homme.php");
            exit;
        }
    } else {
        // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
        header("Location: connection.php");
        exit;
    }
}

// Récupérer toutes les catégories
$stmt = $pdo->query("SELECT * FROM Categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les produits groupés par catégories
$produits_par_categorie = [];
foreach ($categories as $categorie) {
    $stmt = $pdo->prepare("SELECT * FROM Products WHERE categorie_id = ? AND est_actif = 1");
    $stmt->execute([$categorie['id']]);
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $produits_par_categorie[$categorie['nom']] = $produits;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <style>
        /* Style général */
        body {
            font-family: 'Arial', sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
            color: #333;
        }
        /* Section supérieure (hero) */
        .sup {
            height: 600px;
            width: 100%;
            background-color: #ffc0cb; /* Rose doux */
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }
        .sup img {
            height: 100%;
            width: 50%;
            object-fit: cover;
        }
        .sup .texte {
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            font-size: 2em;
            font-weight: bold;
            text-align: left;
            line-height: 1.5;
            max-width: 50%;
        }
        .sup .texte p{
                font-style: italic;
                font-weight: 300;
                font-size: 1em;
                max-width: 100%;
            }
            .sup .texte h1{
               color:white;
            }
        /* Container principal */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            padding: 30px 0;
        }
        h1 {
            text-align: center;
            margin-bottom: 40px;
            color: #1d3557;
        }
        h2 {
            color: #e63946;
            border-bottom: 3px solid #e63946;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
            font-size: 2em;
        }
        .categorie-section {
            margin-bottom: 50px;
        }
        /* Grille des produits */
        .produits {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .produit {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: calc(25% - 20px);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }
        .produit:hover {
            transform: translateY(-5px);
        }
        .produit img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .produit-content {
            padding: 15px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .produit h3 {
            margin: 0 0 10px;
            font-size: 1.2em;
            color: #1d3557;
        }
        .produit p {
            flex: 1;
            font-size: 0.95em;
            margin-bottom: 10px;
        }
        .produit .prix {
            color: #e63946;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        /* Formulaire d'ajout au panier */
        .produit form {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: auto;
        }
        .produit input[type="number"] {
            width: 50px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .produit button {
            background-color: #1d3557;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .produit button:hover {
            background-color: #457b9d;
        }
        /* Responsive */
        @media (max-width: 992px) {
            .produit {
                width: calc(50% - 20px);
            }
        }
        @media (max-width: 768px) {
            .sup {
                flex-direction: column;
                text-align: center;
                height: auto;
                padding: 20px;
            }
            .sup img {
                height: auto;
                width: 100%;
                max-height: 300px;
                margin-bottom: 20px;
            }
            .sup .texte {
                font-size: 1.5em;
                max-width: 100%;
            }
           
            .produit {
                width: calc(100% - 20px);
            }
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    <div class="sup">
        <div class="texte">
            <h1>Toujours plus pour les femmes</h1>
           <p> Découvrez notre collection exclusive de vêtements pour femmes. Des styles modernes et élégants pour chaque occasion.</p></div>
        <img src="img/login-min.jpg" alt="Image d'accueil">
        
    </div>
    <div class="container">
        <?php foreach ($produits_par_categorie as $nom_categorie => $produits): ?>
            <div class="categorie-section">
                <h2><?= htmlspecialchars($nom_categorie) ?></h2>
                <?php if (empty($produits)): ?>
                    <p>Aucun produit disponible pour cette catégorie.</p>
                <?php else: ?>
                    <div class="produits">
                        <?php foreach ($produits as $produit): ?>
                            <div class="produit">
                                <?php if (!empty($produit['image'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($produit['image']) ?>" alt="Image produit">
                                <?php else: ?>
                                    <div style="background:#ddd;height:200px;display:flex;align-items:center;justify-content:center;">Pas d'image</div>
                                <?php endif; ?>
                                <div class="produit-content">
                                    <h3><?= htmlspecialchars($produit['nom']) ?></h3>
                                    <p><?= htmlspecialchars($produit['description']) ?></p>
                                    <div class="prix"><?= number_format($produit['prix'], 2) ?> €</div>
                                    <?php if (isset($_SESSION['user'])): ?>
                                        <form method="POST">
                                            <input type="hidden" name="produit_id" value="<?= $produit['id'] ?>">
                                            <input type="number" name="quantite" value="1" min="1" max="<?= $produit['quantite_stock'] ?>">
                                            <button type="submit" name="ajouter_panier">Ajouter au panier</button>
                                        </form>
                                    <?php else: ?>
                                        <p style="color:gray;font-size:0.9em;">Connectez-vous en tant que client pour commander</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php include('footer.php'); ?>

</body>
</html>
