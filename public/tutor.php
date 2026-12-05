<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/tutors.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/bookings.php';

startSession();
$pageTitle = 'Korepetitoriaus profilis';
$activePage = 'tutors';
$id = filter_var(queryText('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$tutor = null;
$message = '';
if ($id === false) {
    http_response_code(404);
    $message = 'Korepetitorius nerastas.';
} else {
    try {
        $tutor = findTutor(database(), $id);
        if (!$tutor) {
            http_response_code(404);
            $message = 'Korepetitorius nerastas.';
        }
    } catch (RuntimeException $exception) {
        http_response_code(503);
        $message = 'Profilis laikinai nepasiekiamas. Patikrinkite duomenų bazės nustatymus.';
        error_log('Profilio DB užklausa nepavyko.');
    }
}

$availableLessons = [];
$bookingError = '';
$viewer = currentUser();

$timezone = new DateTimeZone('Europe/Vilnius');
$now = (new DateTimeImmutable('now', $timezone))->format('Y-m-d H:i:s');

if ($tutor) {
    try {
        $availableLessons = getAvailableLessons(database(), $id, $now);
    } catch (Throwable $exception) {
        error_log('Laisvų pamokų nuskaitymas nepavyko.');
        $bookingError = 'Pamokos laikinai nepasiekiamos.';
    }
}

require __DIR__ . '/../app/views/header.php';
?>
<section class="container section">
    <a class="clear-link" href="tutors.php">← Visi korepetitoriai</a>
    <?php if (!$tutor): ?>
        <h1>Profilis</h1><div class="notice"><?= e($message) ?></div>
    <?php else: ?>
        <p class="eyebrow">Korepetitoriaus profilis</p>
        <h1><?= e($tutor['name']) ?></h1>
        <p class="lead">Mokymo patirtis: <?= (int)$tutor['experience_years'] ?> m.</p>
        <div class="card profile-bio"><h2>Apie korepetitorių</h2><p><?= e($tutor['bio']) ?></p></div>
        <h2 class="section-heading">Mokomi dalykai</h2>
        <?php if (!$tutor['subjects']): ?><p>Šiuo metu nėra paskelbtų dalykų.</p><?php endif; ?>
        <div class="card-grid">
            <?php foreach ($tutor['subjects'] as $subject): ?>
                <article class="card"><h3><?= e($subject['name']) ?></h3><p><?= (int)$subject['min_grade'] ?>–<?= (int)$subject['max_grade'] ?> klasės</p><p class="price"><?= number_format((float)$subject['price'], 2, ',', ' ') ?> € <span>/ 60 min.</span></p></article>
            <?php endforeach; ?>
        </div>
        
<h2 class="section-heading">Laisvos pamokos</h2>

<?php if ($bookingError): ?>
    <div class="notice" role="alert"><?= e($bookingError) ?></div>
<?php elseif (!$availableLessons): ?>
    <div class="notice">Šiuo metu laisvų pamokų nėra.</div>
<?php endif; ?>

<div class="card-grid">

    <?php foreach ($availableLessons as $lesson): ?>

        <article class="card">

            <span class="tag">Laisva</span>
            <h3><?= e($lesson['subject_name']) ?></h3>
            <p>Data: <?= e(substr($lesson['starts_at'], 0, 16)) ?></p>
            <p>Trukmė: 60 min.</p>
            <p class="price"><?= number_format((float) $lesson['price'], 2, ',', ' ') ?> €</p>

            <?php if (!$viewer): ?>

                <a class="button" href="login.php">Prisijungti ir rezervuoti</a>

            <?php elseif ($viewer['role'] === 'student'): ?>

                <form method="POST" action="bookings.php">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="book">
                    <input type="hidden" name="lesson_id" value="<?= (int) $lesson['id'] ?>">
                    <input type="hidden" name="subject_id" value="<?= (int) $lesson['subject_id'] ?>">
                    <input type="hidden" name="starts_at" value="<?= e($lesson['starts_at']) ?>">
                    <input type="hidden" name="price" value="<?= e((string) $lesson['price']) ?>">

                    <button class="button" type="submit">Rezervuoti pamoką</button>
                </form>

            <?php endif; ?>

        </article>

    <?php endforeach; ?>

</div>

    <?php endif; ?>
</section>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
