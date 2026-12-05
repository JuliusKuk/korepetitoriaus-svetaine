
<?php

require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';

requireLogin();

header('Cache-Control: no-store');

$user = currentUser();

$pageTitle = 'Mano paskyra';
$activePage = 'account';

require __DIR__ . '/../app/views/header.php';
?>

<section class="container section">

    <h1>Sveiki, <?= e($user['name']) ?>!</h1>

    <div class="card">

        <h2>Mano paskyra</h2>

        <p>
            <strong>Vardas:</strong>
            <?= e($user['name']) ?>
        </p>

        <p>
            <strong>El. paštas:</strong>
            <?= e($user['email']) ?>
        </p>

        <p>
            <strong>Paskyros tipas:</strong>
            <?= $user['role'] === 'tutor'
                ? 'Korepetitorius'
                : 'Mokinys' ?>
        </p>

        <?php if ($user['role'] === 'tutor'): ?>
            <a class="button" href="lessons.php">Valdyti pamokas</a>
            <a class="button" href="tutor_dashboard.php">Korepetitoriaus skydelis</a>
            <h2>Korepetitoriaus paskyra</h2>
            <p>Čia vėliau galėsite valdyti pamokas ir rezervacijas.</p>

        <?php else: ?>

            <h2>Mokinio paskyra</h2>
            <p>Čia vėliau galėsite peržiūrėti
               rezervuotas pamokas.</p>

            <a class="button" href="tutors.php">
                Rasti korepetitorių
            </a>
            <a class="button" href="bookings.php">
            Mano rezervacijos
            </a>

        <?php endif; ?>

    </div>

</section>

<?php require __DIR__ . '/../app/views/footer.php'; ?>
