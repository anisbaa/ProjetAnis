<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM administrateur ORDER BY id DESC");
$admins = $stmt->fetchAll();
?>

<div class="card">
    <div class="flex-between mb-4">
        <div>
            <h1><i class="fa-solid fa-users-gear" style="color: var(--text-secondary);"></i> Gestion des Administrateurs</h1>
            <p>Utilisateurs ayant accès au back-office.</p>
        </div>
        <a href="ajouter_administrateur.php" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Nouvel Admin</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($admins) > 0): ?>
                    <?php foreach ($admins as $a): ?>
                        <tr>
                            <td><span style="color: var(--text-muted);">#<?php echo htmlspecialchars($a['id']); ?></span></td>
                            <td style="font-weight: 500;">
                                <i class="fa-solid fa-user-circle" style="margin-right: 5px; color: var(--primary-color);"></i>
                                <?php echo htmlspecialchars($a['username']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($a['email']); ?></td>
                            <td class="actions">
                                <a href="modifier_administrateur.php?id=<?php echo $a['id']; ?>" class="btn btn-secondary btn-sm" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                                <a href="supprimer_administrateur.php?id=<?php echo $a['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet e administrateur ?');" title="Supprimer"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Aucun administrateur trouvé.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>