<?php
header('Content-Type: application/json');
require_once '../config/db.php';

try {
    // On récupère tous les produits de la table stocks
    $stmt = $pdo->query("SELECT id, nom_produit, quantite, prix FROM stocks ORDER BY nom_produit ASC");
    $stocks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($stocks);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>