<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produit_id = $_POST['produit_id'];
    $quantite_vendue = $_POST['quantite'];

    try {
        $pdo->beginTransaction();

        // 1. On vérifie si le stock est suffisant
        $check = $pdo->prepare("SELECT quantite FROM stocks WHERE id = ?");
        $check->execute([$produit_id]);
        $stock_actuel = $check->fetchColumn();

        if ($stock_actuel >= $quantite_vendue) {
            // 2. On met à jour le stock
            $update = $pdo->prepare("UPDATE stocks SET quantite = quantite - ? WHERE id = ?");
            $update->execute([$quantite_vendue, $produit_id]);

            // 3. On pourrait aussi insérer une ligne dans une table 'ventes' ici
            
            $pdo->commit();
            echo "success";
        } else {
            echo "stock_insuffisant";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "error";
    }
}
?>