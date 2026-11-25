<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/tutors.php';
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
        <div class="notice">Pamokų rezervavimas bus įgyvendintas kitame projekto etape.</div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
