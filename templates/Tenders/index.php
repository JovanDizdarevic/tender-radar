<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\Cake\Datasource\EntityInterface> $tenders
 * @var array<int, string> $industries
 * @var array<string, string> $cities
 * @var \Cake\Datasource\EntityInterface|null $authority
 */
use App\Model\Table\TendersTable;

$this->assign('title', 'Tenderi');
$sort = $this->request->getQuery('sort');
$direction = $this->request->getQuery('direction');
?>
<h1 class="h3 mb-3">Tenderi</h1>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query']]) ?>

        <?php if ($authority !== null) : ?>
            <?= $this->Form->hidden('authority_id') ?>
            <div class="alert alert-info py-2 d-flex justify-content-between align-items-center">
                <span>
                    Naručilac: <strong><?= h($authority->name) ?></strong>
                </span>
                <?= $this->Html->link('Ukloni filter', ['action' => 'index'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            </div>
        <?php endif; ?>

        <?php if (is_string($sort) && $sort !== '') : ?>
            <?= $this->Form->hidden('sort') ?>
            <?= $this->Form->hidden('direction') ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6 col-lg-4">
                <?= $this->Form->control('q', [
                    'label' => 'Pretraga (naslov i opis)',
                    'type' => 'search',
                    'placeholder' => 'npr. rekonstrukcija',
                ]) ?>
            </div>
            <div class="col-md-6 col-lg-3">
                <?= $this->Form->control('industry_id', [
                    'label' => 'Delatnost',
                    'type' => 'select',
                    'options' => $industries,
                    'empty' => 'Sve delatnosti',
                ]) ?>
            </div>
            <div class="col-md-6 col-lg-3">
                <?= $this->Form->control('city', [
                    'label' => 'Grad',
                    'type' => 'select',
                    'options' => $cities,
                    'empty' => 'Svi gradovi',
                ]) ?>
            </div>
            <div class="col-md-6 col-lg-2">
                <?= $this->Form->control('status', [
                    'label' => 'Status',
                    'type' => 'select',
                    'options' => TendersTable::STATUSES,
                    'empty' => 'Svi statusi',
                ]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <?= $this->Form->control('value_min', [
                    'label' => 'Vrednost od (RSD)',
                    'type' => 'number',
                    'min' => 0,
                    'step' => 'any',
                ]) ?>
            </div>
            <div class="col-md-6 col-lg-3">
                <?= $this->Form->control('value_max', [
                    'label' => 'Vrednost do (RSD)',
                    'type' => 'number',
                    'min' => 0,
                    'step' => 'any',
                ]) ?>
            </div>
            <div class="col-md-6 col-lg-3">
                <?= $this->Form->control('deadline_from', [
                    'label' => 'Rok od',
                    'type' => 'date',
                ]) ?>
            </div>
            <div class="col-md-6 col-lg-3">
                <?= $this->Form->control('deadline_to', [
                    'label' => 'Rok do',
                    'type' => 'date',
                ]) ?>
            </div>
        </div>
        <div class="d-flex gap-2">
            <?= $this->Form->button('Pretraži', ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link('Poništi filtere', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>

<?php if ($tenders->isEmpty()) : ?>
    <div class="alert alert-info">Nijedan tender ne odgovara zadatim filterima.</div>
<?php else : ?>
    <p class="text-muted small mb-2">
        <?= $this->Paginator->counter('Prikazano {{start}}–{{end}} od {{count}} rezultata') ?>
    </p>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle bg-white mb-0">
            <thead class="table-light">
                <tr>
                    <th><?= $this->Paginator->sort('Tenders.title', 'Naslov') ?></th>
                    <th><?= $this->Paginator->sort('Authorities.name', 'Naručilac') ?></th>
                    <th><?= $this->Paginator->sort('Industries.name', 'Delatnost') ?></th>
                    <th class="text-end"><?= $this->Paginator->sort('Tenders.estimated_value', 'Vrednost') ?></th>
                    <th><?= $this->Paginator->sort('Tenders.published_at', 'Objavljen') ?></th>
                    <th><?= $this->Paginator->sort('Tenders.deadline_at', 'Rok') ?></th>
                    <th><?= $this->Paginator->sort('Tenders.status', 'Status') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tenders as $tender) : ?>
                    <tr>
                        <td><?= $this->Html->link($tender->title, ['action' => 'view', $tender->id]) ?></td>
                        <td>
                            <?php if ($tender->authority !== null) : ?>
                                <?= $this->Html->link($tender->authority->name, ['controller' => 'Companies', 'action' => 'view', $tender->authority->id], ['class' => 'text-reset']) ?>
                            <?php else : ?>
                                –
                            <?php endif; ?>
                        </td>
                        <td><?= h($tender->industry->name ?? '–') ?></td>
                        <td class="text-end text-nowrap">
                            <?= number_format((float)$tender->estimated_value, 0, ',', '.') ?>
                            <?= h($tender->currency) ?>
                        </td>
                        <td class="text-nowrap"><?= h($tender->published_at->format('d.m.Y.')) ?></td>
                        <td class="text-nowrap"><?= h($tender->deadline_at->format('d.m.Y.')) ?></td>
                        <td><?= $this->element('status_badge', ['status' => $tender->status]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <nav class="mt-4" aria-label="Stranice rezultata">
        <ul class="pagination justify-content-center flex-wrap">
            <?= $this->Paginator->first('«') ?>
            <?= $this->Paginator->prev('‹') ?>
            <?= $this->Paginator->numbers(['modulus' => 4]) ?>
            <?= $this->Paginator->next('›') ?>
            <?= $this->Paginator->last('»') ?>
        </ul>
    </nav>
<?php endif; ?>
