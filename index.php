<?php
// Inclusion de la configuration (si nécessaire plus tard pour des requêtes)
require_once 'config/db.php';

// Inclusion de l'en-tête
include 'includes/header.php';
?>

<section class="hero">
    <div class="flex-between" style="margin-bottom: 2rem;">
        <div>
            <h1>Tableau de Bord</h1>
            <p>Bienvenue sur votre espace de gestion Hadir.</p>
        </div>
        <?php if (!isset($_SESSION['user_id'])): ?>
             <a href="login.php" class="btn btn-primary">Se Connecter</a>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="dashboard-grid">
            <!-- Module Produits -->
            <div class="dashboard-card">
                <h3><i class="fa-solid fa-box-open" style="color: var(--primary-color);"></i> Produits</h3>
                <p>Gérez votre inventaire, ajoutez de nouveaux articles et surveillez les niveaux de stock.</p>
                <div class="text-right" style="width: 100%;">
                    <a href="liste_produit.php" class="btn btn-sm">Accéder <i class="fa-solid fa-arrow-right" style="margin-left: 5px;"></i></a>
                </div>
            </div>

            <!-- Module Familles -->
            <div class="dashboard-card">
                <h3><i class="fa-solid fa-tags" style="color: var(--accent-color);"></i> Familles</h3>
                <p>Organisez vos produits par catégories pour une meilleure visibilité.</p>
                 <div class="text-right" style="width: 100%;">
                    <a href="liste_famille.php" class="btn btn-sm">Accéder <i class="fa-solid fa-arrow-right" style="margin-left: 5px;"></i></a>
                </div>
            </div>

            <!-- Module Administrateurs -->
            <div class="dashboard-card">
                <h3><i class="fa-solid fa-users-gear" style="color: var(--text-secondary);"></i> Administrateurs</h3>
                <p>Gérez les accès utilisateurs et les permissions de la plateforme.</p>
                 <div class="text-right" style="width: 100%;">
                    <a href="liste_administrateur.php" class="btn btn-secondary btn-sm">Gérer</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card" style="text-align: center; padding: 4rem 2rem;">
            <i class="fa-solid fa-lock" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
            <h2>Connexion Requise</h2>
            <p style="max-width: 500px; margin: 0 auto 2rem auto;">
                Vous devez être identifié pour accéder aux fonctionnalités de gestion. 
                Veuillez vous connecter avec vos identifiants administrateur.
            </p>
            <a href="login.php" class="btn btn-primary">Se Connecter Maintenant</a>
        </div>
    <?php endif; ?>
</section>

<?php
// Inclusion du pied de page
include 'includes/footer.php';
?>