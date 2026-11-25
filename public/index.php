<?php
require_once __DIR__ . '/../app/helpers.php';
$pageTitle = 'Pradžia';
$activePage = 'home';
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
            <div class="topic"><span class="topic-icon" aria-hidden="true">∑</span><span>Matematika</span></div>
            <div class="topic"><span class="topic-icon" aria-hidden="true">Aa</span><span>Lietuvių kalba</span></div>
            <div class="topic"><span class="topic-icon" aria-hidden="true">EN</span><span>Anglų kalba</span></div>
            <div class="topic"><span class="topic-icon" aria-hidden="true">φ</span><span>Fizika</span></div>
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
