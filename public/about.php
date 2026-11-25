<?php
require_once __DIR__ . '/../app/helpers.php';
$pageTitle = 'Apie projektą';
$activePage = 'about';
require __DIR__ . '/../app/views/header.php';
?>
<section class="container section">
    <p class="eyebrow">PD2 · 2026</p>
    <h1>Apie projektą</h1>
    <div class="card profile-bio"><h2>Projekto tikslas</h2><p>Sukurti internetinę sistemą, padedančią mokiniams rasti korepetitorius, o korepetitoriams – organizuoti individualias pamokas.</p><h2>Projekto būsena</h2><p>Tai pradinė versija. Šiuo metu kuriamas korepetitorių katalogas, o paskyros, rezervacijos ir tvarkaraščiai bus įgyvendinti vėliau.</p><h2>Komanda</h2><p>Autorių vardai ir kontaktinis el. paštas bus įrašyti komandai patikslinus informaciją.</p></div>
</section>
<?php require __DIR__ . '/../app/views/footer.php'; ?>
