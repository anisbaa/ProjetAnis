<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

// Charger les familles pour le select
$stmt = $pdo->query("SELECT * FROM famille ORDER BY libelle");
$familles = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $designation = $_POST['designation'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $quantite_stock = $_POST['quantite_stock'];
    $famille_id = $_POST['famille_id'] ?: null;

    $stmt = $pdo->prepare("INSERT INTO produit (designation, description, prix, quantite_stock, famille_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$designation, $description, $prix, $quantite_stock, $famille_id]);

    header('Location: liste_produit.php');
    exit;
}
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;"><i class="fa-solid fa-box-open" style="color: var(--primary-color);"></i> Ajouter un Produit</h1>
    
    <form method="POST">
        <div class="form-group">
            <label for="designation">Désignation <span style="color: red;">*</span></label>
            <input type="text" id="designation" name="designation" placeholder="Ex: Smartphone X" required>
        </div>

        <div class="form-group">
            <label for="famille_id">Famille</label>
            <select name="famille_id" id="famille_id">
                <option value="">-- Sélectionner une famille --</option>
                <?php foreach ($familles as $f): ?>
                    <option value="<?php echo $f['id']; ?>"><?php echo htmlspecialchars($f['libelle']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="prix">Prix (€) <span style="color: red;">*</span></label>
                <div style="position: relative;">
                    <input type="number" step="0.01" id="prix" name="prix" placeholder="0.00" required style="padding-left: 2rem;">
                    <span style="position: absolute; left: 10px; top: 12px; color: var(--text-muted);">€</span>
                </div>
            </div>
            <div class="form-group">
                <label for="quantite_stock">Quantité en stock <span style="color: red;">*</span></label>
                <input type="number" id="quantite_stock" name="quantite_stock" placeholder="0" required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Description détaillée du produit..."></textarea>
        </div>

        <div class="actions" style="justify-content: flex-end; margin-top: 2rem;">
            <a href="liste_produit.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Enregistrer</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>