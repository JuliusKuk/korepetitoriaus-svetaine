
<?php

require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/tutor_dashboard.php';

requireRole('tutor');

header('Cache-Control: no-store');

$pageTitle = 'Korepetitoriaus skydelis';
$activePage = 'dashboard';

$user = currentUser();
$tutorId = (int) $user['id'];

$timezone = new DateTimeZone('Europe/Vilnius');
$currentTime = new DateTimeImmutable('now', $timezone);

$now = $currentTime->format('Y-m-d H:i:s');
$cutoff = $currentTime->modify('-1 hour')->format('Y-m-d H:i:s');

$success = $_SESSION['dashboard_success'] ?? '';
$error = $_SESSION['dashboard_error'] ?? '';

unset($_SESSION['dashboard_success'], $_SESSION['dashboard_error']);

$profile = [];
$subjects = [];
$bookings = [];
$statistics = [];
$unavailable = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Netinkama užklausa.');
    }

    $action = $_POST['action'] ?? '';

    try {
        $db = database();

        // Profilio redagavimas
        if ($action === 'profile') {

            $bio = $_POST['bio'] ?? '';
            $bio = is_string($bio) ? trim($bio) : '';

            $experience = filter_var(
                $_POST['experience_years'] ?? '',
                FILTER_VALIDATE_INT
            );

            if (!preg_match('/\A.{0,2000}\z/su', $bio)
                || $experience === false
                || $experience < 0 || $experience > 80) {

                throw new InvalidArgumentException(
                    'Įveskite tinkamą aprašymą ir patirtį.'
                );
            }

            updateTutorProfile($db, $tutorId, $bio, $experience);

            $_SESSION['dashboard_success'] = 'Profilis atnaujintas.';

        // Dalyko pridėjimas arba redagavimas
        } elseif ($action === 'subject') {

            $subjectId = filter_var(
                $_POST['subject_id'] ?? '',
                FILTER_VALIDATE_INT
            );

            $price = $_POST['price'] ?? '';

            $minGrade = filter_var(
                $_POST['min_grade'] ?? '',
                FILTER_VALIDATE_INT
            );

            $maxGrade = filter_var(
                $_POST['max_grade'] ?? '',
                FILTER_VALIDATE_INT
            );

            if (!$subjectId || $subjectId < 1
                || !is_string($price)
                || !preg_match('/^\d{1,4}(\.\d{1,2})?$/D', $price)
                || (float) $price > 1000
                || $minGrade === false
                || $maxGrade === false
                || $minGrade < 1 || $maxGrade > 12
                || $minGrade > $maxGrade) {

                throw new InvalidArgumentException(
                    'Patikrinkite mokomojo dalyko duomenis.'
                );
            }

            saveTutorSubject(
                $db, $tutorId, $subjectId,
                $price, $minGrade, $maxGrade
            );

            $_SESSION['dashboard_success'] = 'Dalyko duomenys išsaugoti.';

        // Dalyko šalinimas
        } elseif ($action === 'remove_subject') {

            $subjectId = filter_var(
                $_POST['subject_id'] ?? '',
                FILTER_VALIDATE_INT
            );

            if (!$subjectId || $subjectId < 1
                || !removeTutorSubject($db, $tutorId, $subjectId)) {

                throw new InvalidArgumentException(
                    'Dalyko pašalinti nepavyko.'
                );
            }

            $_SESSION['dashboard_success'] = 'Dalykas pašalintas.';

        // Pamokos užbaigimas
        } elseif ($action === 'complete') {

            $lessonId = filter_var(
                $_POST['lesson_id'] ?? '',
                FILTER_VALIDATE_INT
            );

            if (!$lessonId || $lessonId < 1
                || !completeTutorLesson($db, $tutorId, $lessonId, $cutoff)) {

                throw new InvalidArgumentException(
                    'Šios pamokos užbaigti negalima.'
                );
            }

            $_SESSION['dashboard_success'] = 'Pamoka pažymėta įvykusia.';

        } else {

            throw new InvalidArgumentException('Nežinoma operacija.');

        }

    } catch (InvalidArgumentException $exception) {

        $_SESSION['dashboard_error'] = $exception->getMessage();

    } catch (Throwable $exception) {

        if ($exception instanceof PDOException
            && (int) ($exception->errorInfo[1] ?? 0) === 1451) {

            $_SESSION['dashboard_error'] =
                'Dalyko pašalinti negalima, nes su juo susietos pamokos.';

        } else {

            error_log('Korepetitoriaus skydelio operacija nepavyko.');
            $_SESSION['dashboard_error'] = 'Operacija nepavyko.';

        }
    }

    header('Location: tutor_dashboard.php', true, 303);
    exit;
}

// Duomenų nuskaitymas
try {

    $db = database();

    $profile = getTutorProfile($db, $tutorId);
    $subjects = getDashboardSubjects($db, $tutorId);
    $bookings = getTutorBookings($db, $tutorId);
    $statistics = getTutorStatistics($db, $tutorId, $now);

} catch (Throwable $exception) {

    error_log('Skydelio duomenų nuskaitymas nepavyko.');
    http_response_code(503);
    $unavailable = true;

}

require __DIR__ . '/../app/views/header.php';
?>


<section class="container section">

    <h1>Korepetitoriaus skydelis</h1>
    <p class="lead">Sveiki, <?= e($user['name']) ?>!</p>

    <?php if ($success): ?>
        <div class="notice" role="status"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="notice" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($unavailable): ?>

        <div class="notice">Skydelis laikinai nepasiekiamas.</div>

    <?php else: ?>

        <!-- Statistika -->

        <div class="card-grid">

            <article class="card">
                <p>Laisvos būsimos pamokos</p>
                <h2><?= (int) $statistics['available_count'] ?></h2>
            </article>

            <article class="card">
                <p>Būsimos rezervacijos</p>
                <h2><?= (int) $statistics['booked_count'] ?></h2>
            </article>

            <article class="card">
                <p>Įvykusios pamokos</p>
                <h2><?= (int) $statistics['completed_count'] ?></h2>
            </article>

            <article class="card">
                <p>Įvykusių pamokų vertė</p>
                <h2><?= number_format((float) $statistics['total_value'], 2, ',', ' ') ?> €</h2>
            </article>

        </div>

        <p class="section-heading">
            <a class="button" href="lessons.php">Valdyti pamokas</a>
            <a class="button" href="tutor_report.php">Pamokų ataskaita</a>
        </p>

        <!-- Profilio redagavimas -->

        <h2 class="section-heading">Mano profilis</h2>

        <div class="card profile-bio">

            <form method="POST" action="tutor_dashboard.php" class="auth-form">

                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="profile">

                <div>
                    <label for="bio">Apie mane</label>
                    <textarea id="bio" name="bio" rows="5" maxlength="2000"><?= e($profile['bio'] ?? '') ?></textarea>
                </div>

                <div>
                    <label for="experience_years">Mokymo patirtis (metais)</label>
                    <input type="number" id="experience_years" name="experience_years" min="0" max="80" value="<?= (int) ($profile['experience_years'] ?? 0) ?>" required>
                </div>

                <button class="button" type="submit">Išsaugoti profilį</button>

            </form>

        </div>

        <!-- Mokomieji dalykai -->

        <h2 class="section-heading">Mano mokomieji dalykai</h2>
        <p>Pasirinkite, kokius dalykus mokote, nustatykite kainas ir klases.</p>

        <div class="card-grid">

            <?php foreach ($subjects as $subject): ?>

                <article class="card">

                    <h3><?= e($subject['name']) ?></h3>

                    <?php if ($subject['tutor_id'] !== null): ?>
                        <span class="tag">Priskirtas</span>
                    <?php else: ?>
                        <span class="tag">Nepriskirtas</span>
                    <?php endif; ?>

                    <form method="POST" action="tutor_dashboard.php" class="auth-form">

                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action" value="subject">
                        <input type="hidden" name="subject_id" value="<?= (int) $subject['id'] ?>">

                        <div>
                            <label>Kaina už pamoką (€)
                                <input type="number" name="price" min="0" max="1000" step="0.01" value="<?= e((string) ($subject['price'] ?? 20)) ?>" required>
                            </label>
                        </div>

                        <div>
                            <label>Nuo klasės
                                <input type="number" name="min_grade" min="1" max="12" value="<?= (int) ($subject['min_grade'] ?? 1) ?>" required>
                            </label>
                        </div>

                        <div>
                            <label>Iki klasės
                                <input type="number" name="max_grade" min="1" max="12" value="<?= (int) ($subject['max_grade'] ?? 12) ?>" required>
                            </label>
                        </div>

                        <button class="button" type="submit"><?= $subject['tutor_id'] !== null ? 'Atnaujinti' : 'Pridėti dalyką' ?></button>

                    </form>

                    <?php if ($subject['tutor_id'] !== null): ?>

                        <form method="POST" action="tutor_dashboard.php" class="subject-remove" onsubmit="return confirm('Ar tikrai norite pašalinti dalyką?');">

                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="action" value="remove_subject">
                            <input type="hidden" name="subject_id" value="<?= (int) $subject['id'] ?>">

                            <button class="button danger" type="submit">Pašalinti dalyką</button>

                        </form>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </div>

        <!-- Rezervacijos -->

        <h2 class="section-heading">Mokinių rezervacijos</h2>

        <?php if (!$bookings): ?>
            <div class="notice">Kol kas rezervacijų nėra.</div>
        <?php endif; ?>

        <div class="card-grid">

            <?php foreach ($bookings as $booking): ?>

                <article class="card">

                    <span class="tag"><?= $booking['status'] === 'completed' ? 'Įvykusi' : 'Rezervuota' ?></span>

                    <h3><?= e($booking['subject_name']) ?></h3>
                    <p>Mokinys: <?= e($booking['student_name']) ?></p>
                    <p>Data: <?= e(substr($booking['starts_at'], 0, 16)) ?></p>
                    <p class="price"><?= number_format((float) $booking['price'], 2, ',', ' ') ?> €</p>

                    <?php if ($booking['status'] === 'booked' && $booking['starts_at'] <= $cutoff): ?>

                        <form method="POST" action="tutor_dashboard.php">

                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="action" value="complete">
                            <input type="hidden" name="lesson_id" value="<?= (int) $booking['id'] ?>">

                            <button class="button" type="submit">Pažymėti įvykusia</button>

                        </form>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../app/views/footer.php'; ?>
