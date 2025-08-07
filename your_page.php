<?php
$search = isset($_GET['search']) ? $_GET['search'] : '';

if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE :search OR category LIKE :search");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products");
}
$flowers = $stmt->fetchAll();
?>
