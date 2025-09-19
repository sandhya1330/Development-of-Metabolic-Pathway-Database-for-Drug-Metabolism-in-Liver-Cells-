<?php
require_once 'includes/db.php';

$term = $_GET['term'] ?? '';
$suggestions = [];

if ($term !== '') {
    $stmt = $pdo->prepare("SELECT DISTINCT `Drug Name` FROM drug_data_2500_modified__final_data_ WHERE `Drug Name` LIKE ? LIMIT 10");
    $stmt->execute(["%$term%"]);
    $suggestions = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

echo json_encode($suggestions);
