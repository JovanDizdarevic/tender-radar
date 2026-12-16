<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Početna');
$loggedIn = $this->Identity->isLoggedIn();
?>
<div class="p-4 p-md-5 mb-4 bg-white rounded-3 shadow-sm">
    <h1 class="display-5 fw-bold">Tender<span class="text-warning">Radar</span></h1>
    <p class="fs-5 text-muted col-lg-8 px-0">
        Pretraga firmi i javnih tendera na jednom mestu. Sačuvaj svoje filtere
        i odmah vidi nove tendere iz delatnosti koje te zanimaju.
    </p>
    <?php if ($loggedIn) : ?>
        <p class="mb-0">Prijavljen si kao <strong><?= h($this->Identity->get('email')) ?></strong>.</p>
    <?php else : ?>
        <div class="d-flex flex-wrap gap-2">
            <?= $this->Html->link('Napravi nalog', ['controller' => 'Users', 'action' => 'register'], ['class' => 'btn btn-warning btn-lg']) ?>
            <?= $this->Html->link('Prijavi se', ['controller' => 'Users', 'action' => 'login'], ['class' => 'btn btn-outline-dark btn-lg']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h5 card-title">Katalog firmi</h2>
                <p class="card-text text-muted">Pretraga firmi po delatnosti i gradu.</p>
                <?= $this->Html->link('Otvori katalog', ['controller' => 'Companies', 'action' => 'index'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h5 card-title">Pretraga tendera</h2>
                <p class="card-text text-muted">Filteri po delatnosti, gradu, vrednosti i roku.</p>
                <?= $this->Html->link('Pretraži tendere', ['controller' => 'Tenders', 'action' => 'index'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h5 card-title">Moj radar</h2>
                <p class="card-text text-muted">Sačuvani filteri i novi tenderi od tvoje poslednje posete.</p>
                <span class="badge text-bg-secondary">uskoro</span>
            </div>
        </div>
    </div>
</div>
