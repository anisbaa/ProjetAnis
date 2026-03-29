<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

// Récupération des familles
$stmt = $pdo->query("SELECT * FROM famille ORDER BY id DESC");
$familles = $stmt->fetchAll();
?>

<div class="card">
    <div class="flex-between mb-4">
        <div>
            <h1><i class="fa-solid fa-tags" style="color: var(--accent-color);"></i> Gestion des Familles</h1>
            <p>Catégories de produits.</p>
        </div>
        <a href="ajouter_famille.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Nouvelle Famille</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Libellé</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($familles) > 0): ?>
                    <?php foreach ($familles as $f): ?>
                        <tr>
                            <td><span style="color: var(--text-muted);">#<?php echo htmlspecialchars($f['id']); ?></span></td>
                            <td style="font-weight: 500;"><?php echo htmlspecialchars($f['libelle']); ?></td>
                            <td class="actions">
                                <a href="modifier_famille.php?id=<?php echo $f['id']; ?>" class="btn btn-secondary btn-sm" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                                <a href="supprimer_famille.php?id=<?php echo $f['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Attention : Supprimer une famille peut affecter les produits liés.\nÊtes-vous sûr ?');" title="Supprimer"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center" style="padding: 2rem;">Aucune famille enregistrée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>