<?php
session_start();
require 'config_connection.php';
include 'header.php';

// Vérifier si admin
if ($_SESSION['user']['role'] !== 'responsable') {
    header('Location:homme.php');
    exit();
}

// Attribuer une catégorie
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $categorie_id = intval($_POST['categorie_id']);
    $responsable_id = intval($_POST['responsable_id']);

    $stmt = $pdo->prepare("UPDATE Categories SET responsable_id = ? WHERE id = ?");
    $stmt->execute([$responsable_id, $categorie_id]);
}

// Récupérer tous les responsables et catégories
$responsables = $pdo->query("SELECT id, nom, prenom FROM Users WHERE role = 'responsable'")->fetchAll();
$categories = $pdo->query("SELECT id, nom FROM Categories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attribuer des catégories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        h1, h2 {
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select, button {
            padding: 10px;
            font-size: 16px;
            width: 100%;
            max-width: 300px;
        }
        button {
            background-color: #007BFF;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<?php include('header.php')?>
    <h1>Attribuer des catégories</h1>
    
    <form method="POST">
        <div class="form-group">
            <label>Responsable :</label>
            <select name="responsable_id" required>
                <?php foreach ($responsables as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['prenom'].' '.$r['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Catégorie :</label>
            <select name="categorie_id" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit">Attribuer</button>
    </form>
    
    <h2>Catégories attribuées</h2>
    <table>
        <thead>
            <tr>
                <th>Catégorie</th>
                <th>Responsable</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $assignedCategories = $pdo->query("
                SELECT c.nom AS categorie, CONCAT(u.prenom, ' ', u.nom) AS responsable
                FROM Categories c
                LEFT JOIN Users u ON c.responsable_id = u.id
            ")->fetchAll();

            foreach ($assignedCategories as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['categorie']) ?></td>
                    <td><?= htmlspecialchars($row['responsable'] ?? 'Non attribué') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>