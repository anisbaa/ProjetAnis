<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hadir - Gestion de Stock</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <h2><a href="index.php"><i class="fa-solid fa-cube"></i> Hadir</a></h2>
                </div>
                <ul class="nav-links">
                    <li><a href="index.php">Accueil</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="liste_produit.php">Produits</a></li>
                        <li><a href="liste_famille.php">Familles</a></li>
                        <li><a href="liste_administrateur.php">Admin</a></li>
                        <li><a href="logout.php" class="btn btn-sm btn-danger" style="margin-left: 0.5rem;"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="btn btn-primary btn-sm">Se Connecter</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">