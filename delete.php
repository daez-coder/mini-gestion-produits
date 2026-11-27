<?php

require_once 'config/database.php';

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_POST['id'];

$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

header('Location: index.php');
exit;