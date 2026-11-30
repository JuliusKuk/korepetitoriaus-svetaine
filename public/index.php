<?php
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/database.php';
require_once __DIR__ . '/../app/tutors.php';
$pageTitle = 'Pradžia';
$activePage = 'home';

$topics = [];
$topicIcons = ['∑', 'Aa', 'EN', 'φ'];

try {
    $db = database();
    $topics = findSubjects($db);
} catch (RuntimeException $exception) {
    $topics = [];
}
require __DIR__ . '/../app/views/header.php';
?>
<section class="hero">
    <div class="container hero-inner">
        <div>
            <p class="eyebrow">Individualus mokymasis</p>
            <h1>Rask sau tinkamą korepetitorių.</h1>
            <p class="lead">Mokykis savo tempu, atrask tinkamą mokomąjį dalyką ir išsirink korepetitorių pagal savo poreikius.</p>
            <a class="button" href="tutors.php">Rasti korepetitorių <span aria-hidden="true">→</span></a>
        </div>
        <div class="hero-panel">
    <p class="eyebrow">Mokymosi kryptys</p>
    <h2>Ką norėtum išmokti?</h2>
    <?php if ($topics): ?>
        <?php foreach ($topics as $i => $topic): ?>
        <a class="topic topic-link" href="tutors.php?subject=<?= (int)$topic['id'] ?>">
            <span class="topic-icon" aria-hidden="true"><?= $topicIcons[$i % count($topicIcons)] ?></span>
            <span><?= e($topic['name']) ?></span>
        </a>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="muted">Mokymosi kryptys dabar yra nepasiekiamos. Priežastys gali būti tos, kad DB neveikia arba DB nėra apibrėžta tokių reikšmių.  </p>
    <?php endif; ?>
</div>
        </div>
    </div>
</section>
<section class="container section">
    <p class="eyebrow">Paprasta pradžia</p>
    <h2>Kaip tai veikia?</h2>
    <div class="card-grid">
        <article class="card"><span class="step">01</span><h3>Pasirink dalyką</h3><p>Filtruok korepetitorius pagal dalyką, klasę ir pamokos kainą.</p></article>
        <article class="card"><span class="step">02</span><h3>Susipažink</h3><p>Peržiūrėk korepetitoriaus profilį, mokomus dalykus ir patirtį.</p></article>
        <article class="card"><span class="step">03</span><h3>Planuok pamokas</h3><p>Vėliau čia galėsi rezervuoti pamoką ir valdyti savo tvarkaraštį.</p><span class="tag">Planuojama funkcija</span></article>
    </div>
</section>
<section class="container section compact">
    <div class="callout"><div><h2>Pradėk nuo paieškos</h2><p>Peržiūrėk demonstracinį korepetitorių katalogą.</p></div><a class="button secondary" href="tutors.php">Peržiūrėti katalogą</a></div>
</section>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
