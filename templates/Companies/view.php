<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface $company
 * @var \Cake\Datasource\ResultSetInterface<\Cake\Datasource\EntityInterface>|null $tenders
 * @var int $tenderCount
 */
use App\Model\Table\CompaniesTable;

$this->assign('title', $company->name);
$isAuthority = $company->type === 'authority';
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?= $this->Html->link('Katalog firmi', ['action' => 'index']) ?></li>
        <li class="breadcrumb-item active" aria-current="page"><?= h($company->name) ?></li>
    </ol>
</nav>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <h1 class="h3 mb-0"><?= h($company->name) ?></h1>
            <span class="badge <?= $isAuthority ? 'text-bg-info' : 'text-bg-secondary' ?>">
                <?= h(CompaniesTable::TYPES[$company->type] ?? $company->type) ?>
            </span>
        </div>

        <dl class="row mb-0">
            <dt class="col-sm-3">Delatnost</dt>
            <dd class="col-sm-9"><?= h($company->industry->name ?? '–') ?></dd>

            <dt class="col-sm-3">Grad</dt>
            <dd class="col-sm-9"><?= h($company->city) ?></dd>

            <dt class="col-sm-3">Adresa</dt>
            <dd class="col-sm-9"><?= h($company->address ?: '–') ?></dd>

            <dt class="col-sm-3">Zaposleni</dt>
            <dd class="col-sm-9">
                <?= $company->employees !== null ? number_format((int)$company->employees, 0, ',', '.') : '–' ?>
            </dd>

            <dt class="col-sm-3">Sajt</dt>
            <dd class="col-sm-9"><?= h($company->website ?: '–') ?></dd>
        </dl>
    </div>
</div>

<?php if ($isAuthority) : ?>
    <h2 class="h5 mb-3">
        Tenderi ovog naručioca
        <span class="badge text-bg-light border"><?= number_format($tenderCount, 0, ',', '.') ?></span>
    </h2>

    <?php if ($tenders === null || $tenders->isEmpty()) : ?>
        <div class="alert alert-info">Ovaj naručilac nema objavljenih tendera.</div>
    <?php else : ?>
        <div class="table-responsive shadow-sm rounded">
            <table class="table align-middle bg-white mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Naslov</th>
                        <th>Delatnost</th>
                        <th class="text-end">Vrednost</th>
                        <th>Rok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tenders as $tender) : ?>
                        <tr>
                            <td><?= $this->Html->link($tender->title, ['controller' => 'Tenders', 'action' => 'view', $tender->id]) ?></td>
                            <td><?= h($tender->industry->name ?? '–') ?></td>
                            <td class="text-end text-nowrap">
                                <?= number_format((float)$tender->estimated_value, 0, ',', '.') ?>
                                <?= h($tender->currency) ?>
                            </td>
                            <td class="text-nowrap"><?= h($tender->deadline_at->format('d.m.Y.')) ?></td>
                            <td><?= $this->element('status_badge', ['status' => $tender->status]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($tenderCount > 10) : ?>
            <p class="text-muted small mt-2 mb-1">Prikazano je 10 najnovijih tendera.</p>
        <?php endif; ?>
        <?= $this->Html->link(
            'Svi tenderi ovog naručioca',
            ['controller' => 'Tenders', 'action' => 'index', '?' => ['authority_id' => $company->id]],
            ['class' => 'btn btn-outline-primary btn-sm mt-2'],
        ) ?>
    <?php endif; ?>
<?php else : ?>
    <div class="alert alert-light border">Ova firma nije naručilac tendera.</div>
<?php endif; ?>
