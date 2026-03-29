<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM famille WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        // En cas d'erreur (ex: clé étrangère si des produits sont liés)
        echo "<script>alert('Impossible de supprimer cette famille : elle est peut-être liée à des produits.'); window.location.href='liste_famille.php';</script>";
        exit;
    }
}

header('Location: liste_famille.php');
exit;
