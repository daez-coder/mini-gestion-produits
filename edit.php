<?php

require_once 'config/database.php';

// Vérifier si l'identifiant existe
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];

// Récupérer le produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: index.php');
    exit;
}

// Enregistrer les modifications
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "UPDATE products
            SET name = ?, description = ?, price = ?, stock = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $description, $price, $stock, $id]);

    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un produit</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Modifier un produit</h1>

        <form method="POST">

            <label>Nom du produit</label>
            <input type="text" name="name"
                value="<?= htmlspecialchars($product['name']) ?>" required>

            <br><br>

            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

            <br><br>

            <label>Prix</label>
            <input type="number" name="price" step="0.01"
                value="<?= htmlspecialchars($product['price']) ?>" required>

            <br><br>

            <label>Stock</label>
            <input type="number" name="stock"
                value="<?= htmlspecialchars((string) $product['stock']) ?>" required>

            <br><br>

            <button type="submit" class="btn">Enregistrer les modifications</button>

        </form>

        <br>
        <a href="index.php" class="btn">Retour à la liste</a>
    </div>
</body>
</html>