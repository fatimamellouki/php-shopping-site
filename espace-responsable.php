<?php
session_start();
require 'config_connection.php';

// Vérifier si l'utilisateur est un responsable
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'responsable') {
    header('Location: homme.php');
    exit();
}

$errors = [];

// Récupérer les catégories dont le responsable est responsable
$stmt = $pdo->prepare("SELECT id, nom FROM Categories WHERE responsable_id = ?");
$stmt->execute([$_SESSION['user']['id']]);
$categories = $stmt->fetchAll();

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = floatval($_POST['prix']);
    $quantite = intval($_POST['quantite']);
    $categorie_id = intval($_POST['categorie_id']);

    // Gestion de l'image (on enregistre uniquement le nom du fichier)
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($_FILES['image']['tmp_name']);
        
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (array_key_exists($mimeType, $allowedTypes)) {
            $extension = $allowedTypes[$mimeType];
            // Utilisation d'un nom de fichier unique
            $fileName = bin2hex(random_bytes(8)) . '.' . $extension;
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                // Enregistrement uniquement du nom du fichier
                $image = $fileName;
            } else {
                $errors[] = "Erreur lors du téléchargement de l'image.";
            }
        } else {
            $errors[] = "Format d'image non supporté (JPG/PNG/WEBP uniquement).";
        }
    } else {
        $errors[] = "Veuillez sélectionner une image valide.";
    }

    // Validation et insertion
    if (!empty($nom) && $prix > 0 && $quantite >= 0 && empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO Products (nom, description, prix, quantite_stock, categorie_id, cree_par, image) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $description, $prix, $quantite, $categorie_id, $_SESSION['user']['id'], $image]);
    }
}

// Traitement de la suppression
if (isset($_GET['supprimer'])) {
    $product_id = intval($_GET['supprimer']);
    $stmt = $pdo->prepare("DELETE FROM Products WHERE id = ?");
    $stmt->execute([$product_id]);
}

// Traitement de la modification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier'])) {
    $product_id = intval($_POST['product_id']);
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $prix = floatval($_POST['prix']);
    $quantite = intval($_POST['quantite']);
    $categorie_id = intval($_POST['categorie_id']);

    // On récupère la valeur de l'image actuelle via le champ caché
    $imagePath = $_POST['image_actuelle'] ?? '';

    // Si une nouvelle image a été uploadée alors on la traite
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($_FILES['image']['tmp_name']);
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];
        if (array_key_exists($mimeType, $allowedTypes)) {
            $extension = $allowedTypes[$mimeType];
            $fileName = uniqid() . '.' . $extension;
            $destination = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $imagePath = $fileName;
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE Products 
                           SET nom = ?, description = ?, prix = ?, quantite_stock = ?, categorie_id = ?, cree_par = ?, image = ?
                           WHERE id = ?");
    $stmt->execute([$nom, $description, $prix, $quantite, $categorie_id, $_SESSION['user']['id'], $imagePath, $product_id]);
}

// Récupérer tous les produits des catégories gérées
$products = [];
if (!empty($categories)) {
    $category_ids = array_column($categories, 'id');
    $placeholders = implode(',', array_fill(0, count($category_ids), '?'));
    // Préparer la requête pour récupérer les produits                                                      
    $stmt = $pdo->prepare("SELECT p.*, c.nom as categorie_nom 
                           FROM Products p
                           JOIN Categories c ON p.categorie_id = c.id
                           WHERE p.categorie_id IN ($placeholders)");
    $stmt->execute($category_ids);
    $products = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Responsable</title>
    <style>
        :root {
            --primary: #e63946;
            --secondary: #f1faee;
            --dark: #1d3557;
            --light: #a8dadc;
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        
        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 5%;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        
        .container {
            max-width: 1200px;
            margin: 80px auto 30px;
            padding: 0 20px;
        }
        
        .form-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .form-title {
            color: var(--dark);
            border-bottom: 2px solid var(--light);
            padding-bottom: 10px;
            margin-top: 0;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        
        button:hover {
            opacity: 0.9;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-content {
            padding: 20px;
        }
        
        .product-title {
            font-size: 1.2rem;
            margin: 0 0 10px;
            color: var(--dark);
        }
        
        .product-category {
            display: inline-block;
            background: var(--light);
            color: var(--dark);
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.8rem;
            margin-bottom: 10px;
        }
        
        .product-price {
            font-weight: bold;
            color: var(--primary);
            font-size: 1.2rem;
            margin: 10px 0;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .edit-btn {
            background: var(--light);
            color: var(--dark);
        }
        
        .delete-btn {
            background: #dc3545;
            text-decoration: none;
            border-radius: 5px;
            padding: 5px 10px;
        }
        
        .edit-form {
            display: none;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    
    <div class="container">
        <h1>Espace Responsable</h1>
        <button onclick="toggleAjoutForm()" style="margin-bottom: 20px;">+ Ajouter un produit</button>

        <!-- Formulaire d'ajout de produit -->
        <div class="form-container hidden" id="form-ajout-produit">
            <h2 class="form-title">Ajouter un nouveau produit</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nom">Nom du produit</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="prix">Prix (€)</label>
                    <input type="number" id="prix" name="prix" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="quantite">Quantité en stock</label>
                    <input type="number" id="quantite" name="quantite" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="categorie_id">Catégorie</label>
                    <select id="categorie_id" name="categorie_id" required>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= $categorie['id'] ?>"><?= htmlspecialchars($categorie['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="image">Image du produit</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                <button type="submit" name="ajouter">Ajouter le produit</button>
            </form>
        </div>
        
        <!-- Liste des produits -->
        <h2>Mes produits</h2>
        <?php if (empty($products)): ?>
            <p>Aucun produit dans vos catégories pour le moment.</p>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card" id="product-<?= $product['id'] ?>">
                        <div class="product-content">
                            <?php if (!empty($product['image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($product['image']) ?>" alt="Image du produit" style="width: 100%; height: 400px; object-fit: cover;">
                            <?php else: ?>
                                <div style="width:100%; height:200px; background:#eee; display:flex; align-items:center; justify-content:center;">
                                    <span>Pas d'image</span>
                                </div>
                            <?php endif; ?>
                            <h3 class="product-title"><?= htmlspecialchars($product['nom']) ?></h3>
                            <span class="product-category"><?= htmlspecialchars($product['categorie_nom']) ?></span>
                            <p><?= htmlspecialchars($product['description']) ?></p>
                            <div class="product-price"><?= number_format($product['prix'], 2) ?> €</div>
                            <div>Stock: <?= $product['quantite_stock'] ?></div>
                            
                            <div class="product-actions">
                                <button class="edit-btn" onclick="toggleEditForm(<?= $product['id'] ?>)">Modifier</button>
                                <a href="?supprimer=<?= $product['id'] ?>" class=" edit-btn delete-btn " onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
                            </div>
                            
                            <!-- Formulaire de modification (caché par défaut) -->
                            <div class="edit-form" id="edit-form-<?= $product['id'] ?>">
                                <form method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <!-- Champ caché pour l'image actuelle -->
                                    <input type="hidden" name="image_actuelle" value="<?= htmlspecialchars($product['image']) ?>">
                                    
                                    <div class="form-group">
                                        <label>Nom</label>
                                        <input type="text" name="nom" value="<?= htmlspecialchars($product['nom']) ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea name="description" rows="2"><?= htmlspecialchars($product['description']) ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Prix</label>
                                        <input type="number" name="prix" step="0.01" min="0" value="<?= htmlspecialchars($product['prix']) ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Quantité</label>
                                        <input type="number" name="quantite" min="0" value="<?= htmlspecialchars($product['quantite_stock']) ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Catégorie</label>
                                        <select name="categorie_id" required>
                                            <?php foreach ($categories as $categorie): ?>
                                                <option value="<?= $categorie['id'] ?>" <?= $categorie['id'] == $product['categorie_id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($categorie['nom']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Nouvelle image (optionnel)</label>
                                        <input type="file" name="image" accept="image/*">
                                    </div>
                                    <button type="submit" name="modifier">Enregistrer</button>
                                    <button type="button" onclick="toggleEditForm(<?= $product['id'] ?>)">Annuler</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        function toggleEditForm(productId) {
            const form = document.getElementById(`edit-form-${productId}`);
            form.style.display = form.style.display === 'block' ? 'none' : 'block';
        }
       
        function toggleAjoutForm() {
            const form = document.getElementById("form-ajout-produit");
            form.classList.toggle("hidden");
        }
    </script>
</body>
</html>
