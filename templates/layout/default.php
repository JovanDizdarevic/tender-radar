<?php
/**
 * @var \App\View\AppView $this
 */
$pageTitle = trim($this->fetch('title'));
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle !== '' ? h($pageTitle) . ' | TenderRadar' : 'TenderRadar' ?></title>
    <?= $this->Html->meta('icon') ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <?= $this->Html->css('app') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= $this->Url->build('/') ?>">
                Tender<span class="text-warning">Radar</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false"
                    aria-label="Prikaži meni">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <?php $controller = $this->request->getParam('controller'); ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $controller === 'Pages' ? ' active' : '' ?>" href="<?= $this->Url->build('/') ?>">Početna</a>
                    </li>
                    <li class="nav-item">
                        <?= $this->Html->link('Tenderi', ['controller' => 'Tenders', 'action' => 'index'], ['class' => 'nav-link' . ($controller === 'Tenders' ? ' active' : '')]) ?>
                    </li>
                    <li class="nav-item">
                        <?= $this->Html->link('Firme', ['controller' => 'Companies', 'action' => 'index'], ['class' => 'nav-link' . ($controller === 'Companies' ? ' active' : '')]) ?>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-md-center">
                    <?php if ($this->Identity->isLoggedIn()) : ?>
                        <li class="nav-item">
                            <span class="navbar-text me-md-3">
                                <?= h($this->Identity->get('email')) ?>
                                <?php if ($this->Identity->get('role') === 'admin') : ?>
                                    <span class="badge text-bg-warning">admin</span>
                                <?php endif; ?>
                            </span>
                        </li>
                        <li class="nav-item">
                            <?= $this->Form->postLink(
                                'Odjava',
                                ['controller' => 'Users', 'action' => 'logout'],
                                ['class' => 'btn btn-outline-light btn-sm'],
                            ) ?>
                        </li>
                    <?php else : ?>
                        <li class="nav-item">
                            <?= $this->Html->link('Prijava', ['controller' => 'Users', 'action' => 'login'], ['class' => 'nav-link']) ?>
                        </li>
                        <li class="nav-item">
                            <?= $this->Html->link('Registracija', ['controller' => 'Users', 'action' => 'register'], ['class' => 'btn btn-warning btn-sm ms-md-2']) ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>

    <footer class="border-top bg-white py-3">
        <div class="container small text-muted">
            TenderRadar je demo projekat. Svi podaci su izmišljeni i nemaju veze sa stvarnim organizacijama.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
