
<?php

require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/lessons.php';

requireRole('tutor');

header('Cache-Control: no-store');

$pageTitle = 'Mano pamokos';
$activePage = 'lessons';

$tutorId = (int) currentUser()['id'];

$timezone = new DateTimeZone('Europe/Vilnius');
$now = (new DateTimeImmutable('now', $timezone))->format('Y-m-d H:i:s');

$errors = [];
$lessons = [];
$subjects = [];
$unavailable = false;

$subjectInput = '';
$timeInput = '';

$success = $_SESSION['lesson_success'] ?? '';
unset($_SESSION['lesson_success']);

$editId = filter_var(queryText('edit'), FILTER_VALIDATE_INT);
$deleteId = filter_var(queryText('delete'), FILTER_VALIDATE_INT);

$editing = null;
$deleting = null;

try {
    $db = database();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $action = $_POST['action'] ?? '';
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

        if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $errors[] = 'Netinkama užklausa.';

        } elseif ($action === 'delete') {

            if ($id && deleteLesson($db, $id, $tutorId, $now)) {
                $_SESSION['lesson_success'] = 'Pamoka ištrinta.';
            } else {
                $errors[] = 'Šios pamokos ištrinti negalima.';
            }

        } elseif ($action === 'create' || $action === 'update') {

            $subjectId = filter_var($_POST['subject_id'] ?? '', FILTER_VALIDATE_INT);

            $subjectInput = $_POST['subject_id'] ?? '';
            $subjectInput = is_string($subjectInput) ? $subjectInput : '';

            $dateInput = $_POST['lesson_date'] ?? '';
            $hourInput = $_POST['lesson_hour'] ?? '';

            $dateInput = is_string($dateInput) ? $dateInput : '';
            $hourInput = is_string($hourInput) ? $hourInput : '';

            $timeInput = $dateInput . 'T' . $hourInput;

            $date = false;

            if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/D', $timeInput)) {
                $date = DateTimeImmutable::createFromFormat(
                    '!Y-m-d\TH:i', $timeInput, $timezone
                );
            }

            // Validavimas
            if (!$subjectId || $subjectId < 1) {
                $errors[] = 'Pasirinkite mokomąjį dalyką.';
            }

            if (!$date || $date->format('Y-m-d\TH:i') !== $timeInput
                || $date->format('Y-m-d H:i:s') <= $now) {
                $errors[] = 'Pasirinkite tinkamą ateities datą ir laiką.';
            } elseif ($date->format('i') !== '00') {
                $errors[] = 'Pamoka turi prasidėti pilną valandą.';
            }

            if (!$errors) {

                $startsAt = $date->format('Y-m-d H:i:s');

                if ($action === 'create') {

                    if (createLesson($db, $tutorId, $subjectId, $startsAt)) {
                        $_SESSION['lesson_success'] = 'Pamoka sukurta.';
                    } else {
                        $errors[] = 'Šio dalyko mokyti negalite.';
                    }

                } elseif ($id && updateLesson(
                    $db, $id, $tutorId, $subjectId, $startsAt, $now
                )) {

                    $_SESSION['lesson_success'] = 'Pamoka atnaujinta.';

                } else {
                    $errors[] = 'Pamoka nepakeista. Patikrinkite duomenis ir prieigos teises.';
                }
            }

        } else {
            $errors[] = 'Nežinoma operacija.';
        }

        if (!$errors) {
            header('Location: lessons.php', true, 303);
            exit;
        }
    }

} catch (Throwable $exception) {

    if ($exception instanceof PDOException
        && (int) ($exception->errorInfo[1] ?? 0) === 1062) {

        $errors[] = 'Šiuo laiku jau turite pamoką.';

    } else {
        error_log('Pamokos operacija nepavyko.');
        $errors[] = 'Operacija nepavyko.';
    }
}

try {
    $db = database();

    $subjects = getTutorSubjects($db, $tutorId);
    $lessons = getTutorLessons($db, $tutorId);

    foreach ($lessons as $lesson) {

        if ($lesson['status'] !== 'available'
            || $lesson['starts_at'] <= $now) {
            continue;
        }

        if ((int) $lesson['id'] === $editId) {
            $editing = $lesson;
        }

        if ((int) $lesson['id'] === $deleteId) {
            $deleting = $lesson;
        }
    }

    if (($editId && !$editing) || ($deleteId && !$deleting)) {
        http_response_code(404);
        $errors[] = 'Pamoka nerasta arba jos keisti negalima.';
    }

} catch (Throwable $exception) {

    error_log('Pamokų nuskaitymas nepavyko.');
    http_response_code(503);
    $unavailable = true;
}

if ($editing && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $subjectInput = (string) $editing['subject_id'];
    $timeInput = str_replace(' ', 'T', substr($editing['starts_at'], 0, 16));
}

$statusNames = [
    'available' => 'Laisva',
    'booked' => 'Rezervuota',
    'completed' => 'Įvykusi'
];

require __DIR__ . '/../app/views/header.php';
?>

<section class="container section">

    <h1>Mano pamokos</h1>
    <p class="lead">Kurkite ir valdykite savo pamokų tvarkaraštį.</p>

    <?php if ($success): ?>
        <div class="notice" role="status"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
        <div class="notice" role="alert">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($unavailable): ?>

        <div class="notice">Pamokos laikinai nepasiekiamos.</div>

    <?php else: ?>

        <?php if ($deleting): ?>

            <div class="card lesson-form">
                <h2>Ištrinti pamoką?</h2>
                <p><?= e($deleting['subject_name']) ?> – <?= e($deleting['starts_at']) ?></p>
                <p>Šio veiksmo atšaukti negalėsite.</p>

                <form method="POST" action="lessons.php">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $deleting['id'] ?>">

                    <button class="button danger" type="submit">Patvirtinti šalinimą</button>
                    <a class="button secondary" href="lessons.php">Atšaukti</a>
                </form>
            </div>

        <?php elseif ($subjects): ?>

            <div class="card lesson-form">

                <h2><?= $editing ? 'Redaguoti pamoką' : 'Pridėti pamoką' ?></h2>

                <form method="POST" class="auth-form">

                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">

                    <?php if ($editing): ?>
                        <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
                    <?php endif; ?>

                    <div>
                        <label for="subject_id">Mokomasis dalykas</label>

                        <select id="subject_id" name="subject_id" required>
                            <option value="">Pasirinkite dalyką</option>

                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= (int) $subject['id'] ?>"<?= (string) $subject['id'] === $subjectInput ? ' selected' : '' ?>><?= e($subject['name']) ?> – <?= e($subject['price']) ?> €</option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div>
                        <label for="lesson_date">Pamokos data</label>
                        <input type="date" id="lesson_date" name="lesson_date" value="<?= e(substr($timeInput, 0, 10)) ?>" required>
                    </div>

                    <div>
                        <label for="lesson_hour">Pamokos pradžia</label>
                        <select id="lesson_hour" name="lesson_hour" required>
                            <option value="">Pasirinkite laiką</option>

                            <?php for ($i = 0; $i < 24; $i++): ?>
                                <?php $hour = sprintf('%02d:00', $i); ?>
                                <option value="<?= e($hour) ?>"<?= substr($timeInput, 11, 5) === $hour ? ' selected' : '' ?>><?= e($hour) ?></option>
                            <?php endfor; ?>

                        </select>
                        <small>Pamokos trukmė – 60 min.</small>
                    </div>

                    <button class="button" type="submit"><?= $editing ? 'Išsaugoti pakeitimus' : 'Pridėti pamoką' ?></button>

                    <?php if ($editing): ?>
                        <a href="lessons.php">Atšaukti redagavimą</a>
                    <?php endif; ?>

                </form>

            </div>

        <?php else: ?>

            <div class="notice">Dar neturite priskirtų mokomųjų dalykų.</div>

        <?php endif; ?>

        <h2 class="section-heading">Pamokų sąrašas</h2>

        <?php if (!$lessons): ?>
            <div class="notice">Dar nesukūrėte nė vienos pamokos.</div>
        <?php endif; ?>

        <div class="card-grid">

            <?php foreach ($lessons as $lesson): ?>

                <article class="card">

                    <span class="tag"><?= e($statusNames[$lesson['status']]) ?></span>
                    <h3><?= e($lesson['subject_name']) ?></h3>

                    <p>Data: <?= e(date('Y-m-d H:i', strtotime($lesson['starts_at']))) ?></p>
                    <p>Trukmė: 60 min.</p>
                    <p class="price"><?= number_format((float) $lesson['price'], 2, ',', ' ') ?> €</p>

                    <?php if ($lesson['status'] === 'available' && $lesson['starts_at'] > $now): ?>

                        <div class="lesson-actions">
                            <a class="button secondary" href="lessons.php?edit=<?= (int) $lesson['id'] ?>">Redaguoti</a>
                            <a class="button danger" href="lessons.php?delete=<?= (int) $lesson['id'] ?>">Ištrinti</a>
                        </div>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../app/views/footer.php'; ?>
