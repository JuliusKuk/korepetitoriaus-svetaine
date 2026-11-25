<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/tutors.php';

$pageTitle = 'Korepetitoriai';
$activePage = 'tutors';
$errors = [];
$subjects = [];
$offers = [];
$unavailable = false;
$subjectInput = queryText('subject');
$gradeInput = queryText('grade');
$priceInput = queryText('max_price');
$subjectId = $subjectInput === '' ? null : filter_var($subjectInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$grade = $gradeInput === '' ? null : filter_var($gradeInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);
$maxPrice = $priceInput === '' ? null : filter_var($priceInput, FILTER_VALIDATE_FLOAT);
if ($subjectId === false) $errors[] = 'Pasirinkite tinkamą dalyką.';
if ($grade === false) $errors[] = 'Klasė turi būti nuo 1 iki 12.';
if ($maxPrice === false || ($maxPrice !== null && ($maxPrice < 0 || $maxPrice > 1000))) $errors[] = 'Kaina turi būti nuo 0 iki 1000 €.';

try {
    $db = database();
    $subjects = findSubjects($db);
    if (is_int($subjectId) && !in_array($subjectId, array_map('intval', array_column($subjects, 'id')), true)) {
        $errors[] = 'Pasirinktas dalykas nerastas.';
    }
    if (!$errors) $offers = findTutorOffers($db, $subjectId, $grade, $maxPrice);
} catch (RuntimeException $exception) {
    $unavailable = true;
    http_response_code(503);
    // Techninės klaidos nerodomos lankytojams.
    error_log('Katalogo DB užklausa nepavyko. Patikrinkite vietinę konfigūraciją.');
}
if ($errors && !$unavailable) http_response_code(400);
require __DIR__ . '/../app/views/header.php';
?>
<section class="container section">
    <p class="eyebrow">Katalogas</p>
    <h1>Korepetitoriai</h1>
    <p class="lead">Pasirink pagal dalyką, klasę ir tau tinkamą kainą.</p>
    <?php if ($unavailable): ?>
        <div class="notice" role="status"><strong>Katalogas laikinai nepasiekiamas.</strong> Jeigu projektą paleidžiate pirmą kartą, sukurkite duomenų bazę pagal README instrukcijas.</div>
    <?php else: ?>
        <?php if ($errors): ?><div class="notice" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form class="filter-form" action="tutors.php" method="get">
            <div><label for="subject">Dalykas</label><select id="subject" name="subject"><option value="">Visi dalykai</option><?php foreach ($subjects as $s): ?><option value="<?= (int)$s['id'] ?>"<?= (int)$s['id'] === $subjectId ? ' selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
            <div><label for="grade">Klasė</label><select id="grade" name="grade"><option value="">Visos klasės</option><?php for ($i=1; $i<=12; $i++): ?><option value="<?= $i ?>"<?= $i === $grade ? ' selected' : '' ?>><?= $i ?> klasė</option><?php endfor; ?></select></div>
            <div><label for="max_price">Kaina iki (€)</label><input id="max_price" name="max_price" type="number" min="0" max="1000" step="0.01" value="<?= e($priceInput) ?>" placeholder="25"></div>
            <button class="button" type="submit">Filtruoti</button>
            <a class="clear-link" href="tutors.php">Išvalyti</a>
        </form>
        <?php if (!$errors): ?>
        <p class="muted">Rasta pasiūlymų: <?= count($offers) ?></p>
        <?php if (!$offers): ?><div class="notice">Pagal pasirinktus filtrus pasiūlymų nerasta.</div><?php endif; ?>
        <div class="card-grid">
            <?php foreach ($offers as $offer): ?>
            <article class="card tutor-card">
                <span class="tag"><?= e($offer['subject_name']) ?></span>
                <h2><?= e($offer['tutor_name']) ?></h2>
                <p><?= (int)$offer['min_grade'] ?>–<?= (int)$offer['max_grade'] ?> klasės · Patirtis: <?= (int)$offer['experience_years'] ?> m.</p>
                <p class="price"><?= number_format((float)$offer['price'], 2, ',', ' ') ?> € <span>/ 60 min.</span></p>
                <a class="button secondary" href="tutor.php?id=<?= (int)$offer['tutor_id'] ?>">Peržiūrėti profilį</a>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
