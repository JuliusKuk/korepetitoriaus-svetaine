<?php

require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/tutor_report.php';

requireRole('tutor');
header('Cache-Control: no-store');

$user = currentUser();

$timezone = new DateTimeZone('Europe/Vilnius');
$currentMonth = (new DateTimeImmutable('now', $timezone))->format('Y-m');
$month = queryText('month');

if (!preg_match('/^[1-9]\d{3}-(0[1-9]|1[0-2])$/D', $month)) {
    $month = $currentMonth;
}

$lessons = [];
$unavailable = false;

try {
    $lessons = getTutorMonthlyReport((int) $user['id'], $month);
} catch (Throwable $exception) {
    error_log('Pamokų ataskaitos duomenų nuskaitymas nepavyko.');
    http_response_code(503);
    $unavailable = true;
}

$totalLessons = count($lessons);
$totalValue = array_sum(array_column($lessons, 'price'));

$pageTitle = 'Pamokų ataskaita';
$activePage = '';

require __DIR__ . '/../app/views/header.php';

?>

<section class="container section report-page">

    <h1>Pamokų ataskaita</h1>

    <div class="report-controls">

        <form method="GET">
            <label for="month">Pasirinkite mėnesį</label>

            <input
                type="month"
                id="month"
                name="month"
                value="<?= e($month) ?>"
                required
            >

            <button type="submit">Rodyti</button>
        </form>

        <button type="button" onclick="window.print()">
            Spausdinti / Išsaugoti PDF
        </button>

    </div>

    <p>Korepetitorius: <?= e($user['name']) ?></p>
    <p>Ataskaitos laikotarpis: <?= e($month) ?></p>

    <?php if ($unavailable): ?>
        <div class="notice" role="alert">
            Ataskaita laikinai nepasiekiama.
        </div>
    <?php else: ?>
    <div class="report-summary">

        <div class="report-stat">
            <p>Įvykusios pamokos</p>
            <h2><?= $totalLessons ?></h2>
        </div>

        <div class="report-stat">
            <p>Bendra pamokų vertė</p>
            <h2><?= number_format($totalValue, 2, ',', ' ') ?> €</h2>
        </div>

    </div>

    <?php if (empty($lessons)): ?>

        <p>Šį mėnesį įvykusių pamokų nėra.</p>

    <?php else: ?>

        <div class="report-table-wrapper">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Data ir laikas</th>
                        <th>Mokinys</th>
                        <th>Dalykas</th>
                        <th>Kaina</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($lessons as $lesson): ?>

                        <tr>
                            <td>
                                <?= e(date('Y-m-d H:i', strtotime($lesson['starts_at']))) ?>
                            </td>

                            <td>
                                <?= e($lesson['student_name'] ?? 'Nenurodytas') ?>
                            </td>

                            <td>
                                <?= e($lesson['subject_name']) ?>
                            </td>

                            <td>
                                <?= number_format($lesson['price'], 2, ',', ' ') ?> €
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>
    <?php endif; ?>

    <a class="report-back" href="tutor_dashboard.php">
        Grįžti į korepetitoriaus skydelį
    </a>

</section>

<?php require __DIR__ . '/../app/views/footer.php'; ?>