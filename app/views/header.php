<?php

require_once __DIR__ . '/../auth.php';

startSession();

$loggedUser = currentUser();

?>
<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Korepetitoriaus svetainė</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/main.js" defer></script>
</head>
<body>
<a class="skip-link" href="#content">Pereiti prie turinio</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">Korepetitoriaus svetainė</a>
        <nav aria-label="Pagrindinė navigacija">
            <a href="index.php"<?= $activePage === 'home' ? ' aria-current="page"' : '' ?>>Pradžia</a>
            <a href="tutors.php"<?= $activePage === 'tutors' ? ' aria-current="page"' : '' ?>>Korepetitoriai</a>
            <a href="about.php"<?= $activePage === 'about' ? ' aria-current="page"' : '' ?>>Apie projektą</a>

            <?php if ($loggedUser): ?>
                <a href="account.php"<?= $activePage === 'account' ? ' aria-current="page"' : '' ?>>Mano paskyra</a>
                <form method="POST" action="logout.php" class="logout-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <button type="submit" class="logout-button">Atsijungti</button>
                </form>
            <?php else: ?>
                <a href="login.php"<?= $activePage === 'login' ? ' aria-current="page"' : '' ?>>Prisijungti</a>
                <a href="register.php"<?= $activePage === 'register' ? ' aria-current="page"' : '' ?>>Registracija</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main id="content">
