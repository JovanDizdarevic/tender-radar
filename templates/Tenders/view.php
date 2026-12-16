<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $tender
 */
$this->assign('title', $tender->title);

$daysLeft = null;
if ($tender->status === 'open') {
    $daysLeft = (int)floor(($tender->deadline_at->getTimestamp() - time()) / 86400);
}
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?= $this->Html->link('Tenderi', ['action' => 'index']) ?></li>
        <li class="breadcrumb-item active" aria-current="page">Tender #<?= (int)$tender->id ?></li>
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <h1 class="h3 mb-0"><?= h($tender->title) ?></h1>
            <?= $this->element('status_badge', ['status' => $tender->status]) ?>
        </div>

        <?php if ($daysLeft !== null) : ?>
            <p class="<?= $daysLeft <= 3 ? 'text-danger' : 'text-success' ?> fw-semibold">
                <?php if ($daysLeft > 0) : ?>
                    Do isteka roka: još <?= $daysLeft ?> <?= $daysLeft === 1 ? 'dan' : 'dana' ?>.
                <?php else : ?>
                    Rok ističe danas.
                <?php endif; ?>
            </p>
        <?php endif; ?>

        <dl class="row mb-4">
            <dt class="col-sm-3">Naručilac</dt>
            <dd class="col-sm-9">
                <?php if ($tender->authority !== null) : ?>
                    <?= $this->Html->link($tender->authority->name, ['controller' => 'Companies', 'action' => 'view', $tender->authority->id]) ?>
                <?php else : ?>
                    –
                <?php endif; ?>
            </dd>

            <dt class="col-sm-3">Delatnost</dt>
            <dd class="col-sm-9"><?= h($tender->industry->name ?? '–') ?></dd>

            <dt class="col-sm-3">Grad</dt>
            <dd class="col-sm-9"><?= h($tender->city) ?></dd>

            <dt class="col-sm-3">Procenjena vrednost</dt>
            <dd class="col-sm-9">
                <?= number_format((float)$tender->estimated_value, 0, ',', '.') ?> <?= h($tender->currency) ?>
            </dd>

            <dt class="col-sm-3">Objavljen</dt>
            <dd class="col-sm-9"><?= h($tender->published_at->format('d.m.Y.')) ?></dd>

            <dt class="col-sm-3">Rok za ponude</dt>
            <dd class="col-sm-9"><?= h($tender->deadline_at->format('d.m.Y.')) ?></dd>
        </dl>

        <h2 class="h5">Opis</h2>
        <p class="mb-0"><?= nl2br(h((string)$tender->description)) ?></p>
    </div>
</div>

<?php if ($tender->authority !== null) : ?>
    <p class="mt-3">
        <?= $this->Html->link(
            'Svi tenderi ovog naručioca',
            ['action' => 'index', '?' => ['authority_id' => $tender->authority->id]],
            ['class' => 'btn btn-outline-primary btn-sm'],
        ) ?>
    </p>
<?php endif; ?>
