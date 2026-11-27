
<?php

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO products (name, description, price, stock)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $name,
        $description,
        $price,
        $stock
    ]);

    header('Location: add.php?success=1');
    exit;
}
?>



<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Ajouter un produit</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <div class="container">
            <h1>Ajouter un produit</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <p>Produit ajouté avec succès !</p>
            <?php endif; ?>
            
            <form method="POST">

                <label>Nom du produit</label>
                <input type="text" name="name" required>

                <br><br>

                <label>Description</label>
                <textarea name="description"></textarea>

                <br><br>

                <label>Prix</label>
                <input type="number" name="price" step="0.01" required>

                <br><br>

                <label>Stock</label>
                <input type="number" name="stock" required>

                <br><br>

                <button type="submit" class="btn">Ajouter le produit</button>

            </form>
        </div>
    </body>
</html>
