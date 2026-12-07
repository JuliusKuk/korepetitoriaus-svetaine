
<?php

require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/bookings.php';

requireRole('student');

header('Cache-Control: no-store');

$pageTitle = 'Mano rezervacijos';
$activePage = 'bookings';

$studentId = (int) currentUser()['id'];

$timezone = new DateTimeZone('Europe/Vilnius');
$now = (new DateTimeImmutable('now', $timezone))->format('Y-m-d H:i:s');

$success = $_SESSION['booking_success'] ?? '';
$error = $_SESSION['booking_error'] ?? '';

unset($_SESSION['booking_success'], $_SESSION['booking_error']);

$bookings = [];
$unavailable = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Netinkama užklausa.');
    }

    $action = $_POST['action'] ?? '';
    $lessonId = filter_var($_POST['lesson_id'] ?? '', FILTER_VALIDATE_INT);

    try {
        $db = database();

        if (!$lessonId || $lessonId < 1) {

            $_SESSION['booking_error'] = 'Netinkama pamoka.';

        } elseif ($action === 'book') {

            $subjectId = filter_var($_POST['subject_id'] ?? '', FILTER_VALIDATE_INT);
            $startsAt = $_POST['starts_at'] ?? '';
            $price = $_POST['price'] ?? '';

            if (!$subjectId || $subjectId < 1
                || !is_string($startsAt)
                || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D', $startsAt)
                || !is_string($price)
                || !preg_match('/^\d{1,6}(\.\d{1,2})?$/D', $price)) {

                $_SESSION['booking_error'] = 'Netinkami pamokos duomenys.';

            } elseif (bookLesson($db, $lessonId, $studentId, $subjectId, $startsAt, $price, $now)) {

                $_SESSION['booking_success'] = 'Pamoka sėkmingai rezervuota.';

            } else {

                $_SESSION['booking_error'] = 'Pamoka pakeista arba jos rezervuoti nebegalima.';

            }

        } elseif ($action === 'cancel') {

            if (cancelBooking($db, $lessonId, $studentId, $now)) {
                $_SESSION['booking_success'] = 'Rezervacija atšaukta.';
            } else {
                $_SESSION['booking_error'] = 'Šios rezervacijos atšaukti negalima.';
            }

        } else {

            $_SESSION['booking_error'] = 'Nežinoma operacija.';

        }

    } catch (Throwable $exception) {

        if ($exception instanceof PDOException
            && (int) ($exception->errorInfo[1] ?? 0) === 1062) {

            $_SESSION['booking_error'] = 'Šiuo laiku jau turite rezervuotą pamoką.';

        } else {

            error_log('Rezervavimo operacija nepavyko.');
            $_SESSION['booking_error'] = 'Operacija nepavyko.';

        }
    }

    header('Location: bookings.php', true, 303);
    exit;
}

try {
    $bookings = getStudentBookings(database(), $studentId);

} catch (Throwable $exception) {

    error_log('Rezervacijų nuskaitymas nepavyko.');
    http_response_code(503);
    $unavailable = true;

}

$statusNames = [
    'booked' => 'Rezervuota',
    'completed' => 'Įvykusi'
];

require __DIR__ . '/../app/views/header.php';
?>

<section class="container section">

    <h1>Mano rezervacijos</h1>
    <p class="lead">Peržiūrėkite ir valdykite savo rezervuotas pamokas.</p>

    <?php if ($success): ?>
        <div class="notice" role="status"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="notice" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($unavailable): ?>
        <div class="notice">Rezervacijos laikinai nepasiekiamos.</div>
    <?php elseif (!$bookings): ?>
        <div class="notice">Dar neturite rezervuotų pamokų.</div>
    <?php endif; ?>

    <div class="card-grid">

        <?php foreach ($bookings as $booking): ?>

            <article class="card">

                <span class="tag"><?= e($statusNames[$booking['status']]) ?></span>

                <h3><?= e($booking['subject_name']) ?></h3>
                <p>Korepetitorius: <?= e($booking['tutor_name']) ?></p>
                <p>Data: <?= e(substr($booking['starts_at'], 0, 16)) ?></p>
                <p>Trukmė: 60 min.</p>
                <p class="price"><?= number_format((float) $booking['price'], 2, ',', ' ') ?> €</p>

                <?php if ($booking['status'] === 'booked' && $booking['starts_at'] > $now): ?>

                    <form method="POST" action="bookings.php" onsubmit="return confirm('Ar tikrai norite atšaukti rezervaciją?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action" value="cancel">
                        <input type="hidden" name="lesson_id" value="<?= (int) $booking['id'] ?>">

                        <button class="button danger" type="submit">Atšaukti rezervaciją</button>
                    </form>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    </div>

    <p><a class="button secondary" href="tutors.php">Rasti korepetitorių</a></p>

</section>

<?php require __DIR__ . '/../app/views/footer.php'; ?>
