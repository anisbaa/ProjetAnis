<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

// Récupération des produits avec le nom de la famille
$sql = "SELECT p.*, f.libelle as famille_libelle 
        FROM produit p 
        LEFT JOIN famille f ON p.famille_id = f.id 
        ORDER BY p.id DESC";
$stmt = $pdo->query($sql);
$produits = $stmt->fetchAll();
?>

<div class="card">
    <div class="flex-between mb-4">
        <div>
           <h1><i class="fa-solid fa-box-open" style="color: var(--primary-color);"></i> Gestion des Produits</h1>
           <p>Liste de tous les produits disponibles en stock.</p>
        </div>
        <a href="ajouter_produit.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Ajouter un Produit</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Famille</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($produits) > 0): ?>
                    <?php foreach ($produits as $p): ?>
                        <tr>
                            <td style="font-weight: 500;"><?php echo htmlspecialchars($p['designation']); ?></td>
                            <td style="font-weight: 600; color: var(--success-color);"><?php echo htmlspecialchars($p['prix']); ?> €</td>
                            <td>
                                <?php if ($p['quantite_stock'] > 10): ?>
                                    <span class="badge badge-success"><?php echo htmlspecialchars($p['quantite_stock']); ?></span>
                                <?php elseif ($p['quantite_stock'] > 0): ?>
                                    <span class="badge badge-warning"><?php echo htmlspecialchars($p['quantite_stock']); ?></span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Rupture</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge" style="background: var(--bg-body); color: var(--text-secondary);"><?php echo htmlspecialchars($p['famille_libelle'] ?? 'Aucune'); ?></span></td>
                            <td class="actions">
                                <a href="modifier_produit.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary btn-sm" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                                <a href="supprimer_produit.php?id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');" title="Supprimer"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 2rem; color: var(--text-muted);">Aucun produit trouvé.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>