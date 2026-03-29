<?php
require_once 'config/db.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash du mot de passe
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO administrateur (username, email, password) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$username, $email, $hashed_password]);
        header('Location: liste_administrateur.php');
        exit;
    } catch (PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;"><i class="fa-solid fa-user-plus" style="color: var(--text-secondary);"></i> Ajouter un Administrateur</h1>
    <?php if (isset($error)): ?>
        <p style="color: var(--danger-color); background: #fee2e2; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem; border: 1px solid #fecaca;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label for="username">Nom d'utilisateur <span style="color: red;">*</span></label>
            <input type="text" id="username" name="username" placeholder="jdoe" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="john@example.com">
        </div>
        <div class="form-group">
            <label for="password">Mot de passe <span style="color: red;">*</span></label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="actions" style="justify-content: flex-end; margin-top: 2rem;">
            <a href="liste_administrateur.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Créer</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>