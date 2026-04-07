<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = $_POST['user'] ?? '';
    $pass_input = $_POST['pass'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM membres WHERE identifiant = ?");
    $stmt->execute([$user_input]);
    $user = $stmt->fetch();

    if ($user && ($pass_input === $user['mot_de_passe'])) {
        $_SESSION['user'] = $user['identifiant'];
        echo "success";
    } else {
        echo "error";
    }
}
?>