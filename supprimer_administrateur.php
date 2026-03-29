<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
$id = $_GET['id'] ?? null;
if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM administrateur WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // Silence or error
    }
}
header('Location: liste_administrateur.php');
exit;
