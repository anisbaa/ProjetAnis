<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: liste_produit.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM produit WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    echo "Produit introuvable.";
    exit;
}

// Familles
$stmt = $pdo->query("SELECT * FROM famille ORDER BY libelle");
$familles = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $designation = $_POST['designation'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $quantite_stock = $_POST['quantite_stock'];
    $famille_id = $_POST['famille_id'] ?: null;

    $sql = "UPDATE produit SET designation=?, description=?, prix=?, quantite_stock=?, famille_id=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$designation, $description, $prix, $quantite_stock, $famille_id, $id]);

    header('Location: liste_produit.php');
    exit;
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;"><i class="fa-solid fa-pen-to-square" style="color: var(--primary-color);"></i> Modifier le Produit</h1>
    
    <form method="POST">
        <div class="form-group">
            <label for="designation">Désignation <span style="color: red;">*</span></label>
            <input type="text" id="designation" name="designation"
                value="<?php echo htmlspecialchars($produit['designation']); ?>" required>
        </div>

        <div class="form-group">
            <label for="famille_id">Famille</label>
            <select name="famille_id" id="famille_id">
                <option value="">-- Sélectionner une famille --</option>
                <?php foreach ($familles as $f): ?>
                    <option value="<?php echo $f['id']; ?>" <?php if ($f['id'] == $produit['famille_id'])
                           echo 'selected'; ?>>
                        <?php echo htmlspecialchars($f['libelle']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="prix">Prix (€) <span style="color: red;">*</span></label>
                 <div style="position: relative;">
                    <input type="number" step="0.01" id="prix" name="prix"
                        value="<?php echo htmlspecialchars($produit['prix']); ?>" required style="padding-left: 2rem;">
                    <span style="position: absolute; left: 10px; top: 12px; color: var(--text-muted);">€</span>
                </div>
            </div>
            <div class="form-group">
                <label for="quantite_stock">Quantité en stock <span style="color: red;">*</span></label>
                <input type="number" id="quantite_stock" name="quantite_stock"
                    value="<?php echo htmlspecialchars($produit['quantite_stock']); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"
                rows="4"><?php echo htmlspecialchars($produit['description']); ?></textarea>
        </div>

        <div class="actions" style="justify-content: flex-end; margin-top: 2rem;">
            <a href="liste_produit.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Mettre à jour</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>