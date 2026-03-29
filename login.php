<?php
require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM administrateur WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
include 'includes/header.php';
?>

<div class="login-container card">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 style="color: var(--primary-color); margin-bottom: 0.5rem;"><i class="fa-solid fa-cube"></i> Hadir</h1>
        <p>Gestion de Stock</p>
    </div>
    
    <h2 style="text-align: center; margin-bottom: 2rem; font-size: 1.5rem;">Connexion</h2>

    <?php if ($error): ?>
        <div style="background-color: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="username">Nom d'utilisateur</label>
            <div style="position: relative;">
                <input type="text" id="username" name="username" required autofocus style="padding-left: 2.5rem;">
                <i class="fa-solid fa-user" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <div style="position: relative;">
                <input type="password" id="password" name="password" required style="padding-left: 2.5rem;">
                <i class="fa-solid fa-lock" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.875rem;">
            Se connecter <i class="fa-solid fa-arrow-right" style="margin-left: 0.5rem;"></i>
        </button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>