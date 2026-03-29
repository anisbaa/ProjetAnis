<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: liste_administrateur.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM administrateur WHERE id = ?");
$stmt->execute([$id]);
$admin = $stmt->fetch();

if (!$admin) {
    echo "Admin introuvable";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        // Mise à jour avec mot de passe
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE administrateur SET username = ?, email = ?, password = ? WHERE id = ?");
        $stmt->execute([$username, $email, $hashed_password, $id]);
    } else {
        // Mise à jour sans changer le mot de passe
        $stmt = $pdo->prepare("UPDATE administrateur SET username = ?, email = ? WHERE id = ?");
        $stmt->execute([$username, $email, $id]);
    }
    header('Location: liste_administrateur.php');
    exit;
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;"><i class="fa-solid fa-user-pen" style="color: var(--text-secondary);"></i> Modifier l'Administrateur</h1>
    <form method="POST">
        <div class="form-group">
            <label for="username">Nom d'utilisateur <span style="color: red;">*</span></label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>">
        </div>
        <div class="form-group">
            <label for="password">Nouveau mot de passe <small style="color: var(--text-muted); font-weight: normal;">(laisser vide pour ne pas changer)</small></label>
            <input type="password" id="password" name="password">
        </div>
        <div class="actions" style="justify-content: flex-end; margin-top: 2rem;">
            <a href="liste_administrateur.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Mettre à jour</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>