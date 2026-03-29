<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: liste_famille.php');
    exit;
}

// Récupération
$stmt = $pdo->prepare("SELECT * FROM famille WHERE id = ?");
$stmt->execute([$id]);
$famille = $stmt->fetch();

if (!$famille) {
    echo "Famille introuvable.";
    exit;
}

// Traitement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle']);
    if (!empty($libelle)) {
        $stmt = $pdo->prepare("UPDATE famille SET libelle = ? WHERE id = ?");
        $stmt->execute([$libelle, $id]);
        header('Location: liste_famille.php');
        exit;
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;"><i class="fa-solid fa-pen-to-square" style="color: var(--accent-color);"></i> Modifier une Famille</h1>
    <form method="POST">
        <div class="form-group">
            <label for="libelle">Libellé <span style="color: red;">*</span></label>
            <input type="text" id="libelle" name="libelle" value="<?php echo htmlspecialchars($famille['libelle']); ?>" required>
        </div>
        <div class="actions" style="justify-content: flex-end; margin-top: 2rem;">
            <a href="liste_famille.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Mettre à jour</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>