<?php

require_once 'config/database.php';

$sql = "SELECT * FROM products ORDER BY id DESC";
$stmt = $pdo->query($sql);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des produits</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
    <h1>Gestion des produits</h1>

    <a href="add.php" class="btn">Ajouter un produit</a>

    <h2>Liste des produits</h2>

    <?php if (count($products) > 0): ?>
                    
        <table>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($products as $product): ?>

                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= htmlspecialchars($product['description'] ?? '') ?></td>
                    <td><?= number_format((float) $product['price'], 2) ?></td>
                    <td><?= $product['stock'] ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $product['id'] ?>" class="btn-edit">Modifier</a>
                        
                        <form action="delete.php" method="POST"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">

                            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">

                            <button type="submit" class="btn-delete">Supprimer</button>

                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Aucun produit enregistré.</p>

    <?php endif; ?>
    </div>
</body>

</html>