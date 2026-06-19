<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentCar</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1><a href="/">RentCar</a></h1>
        <nav>
            <a href="/">Voitures</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/profile">Mon profil</a>
                <a href="/reservations">Mes réservations</a>
                <a href="/logout">Déconnexion</a>
            <?php else: ?>
                <a href="/login">Connexion</a>
                <a href="/register">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
