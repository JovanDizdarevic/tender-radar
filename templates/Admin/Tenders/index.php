<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\Cake\Datasource\EntityInterface> $tenders
 * @var array<int, string> $industries
 */
use App\Model\Table\TendersTable;

$this->assign('title', 'Administracija: tenderi');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Administracija: tenderi</h1>
    <?= $this->Html->link('Dodaj tender', ['action' => 'add'], ['class' => 'btn btn-warning']) ?>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query']]) ?>
        <div class="row">
            <div class="col-md-5">
                <?= $this->Form->control('q', [
                    'label' => 'Pretraga (naslov i opis)',
                    'type' => 'search',
                ]) ?>
            </div>
            <div class="col-md-4">
                <?= $this->Form->control('industry_id', [
                    'label' => 'Delatnost',
                    'type' => 'select',
                    'options' => $industries,
                    'empty' => 'Sve delatnosti',
                ]) ?>
            </div>
            <div class="col-md-3">
                <?= $this->Form->control('status', [
                    'label' => 'Status',
                    'type' => 'select',
                    'options' => TendersTable::STATUSES,
                    'empty' => 'Svi statusi',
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
                    <th><?= $this->Paginator->sort('Tenders.deadline_at', 'Rok') ?></th>
                    <th><?= $this->Paginator->sort('Tenders.status', 'Status') ?></th>
                    <th class="text-end">Akcije</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tenders as $tender) : ?>
                    <tr>
                        <td>
                            <?= $this->Html->link($tender->title, ['prefix' => false, 'controller' => 'Tenders', 'action' => 'view', $tender->id]) ?>
                        </td>
                        <td><?= h($tender->authority->name ?? '–') ?></td>
                        <td><?= h($tender->industry->name ?? '–') ?></td>
                        <td class="text-end text-nowrap">
                            <?= number_format((float)$tender->estimated_value, 0, ',', '.') ?>
                            <?= h($tender->currency) ?>
                        </td>
                        <td class="text-nowrap"><?= h($tender->deadline_at->format('d.m.Y.')) ?></td>
                        <td><?= $this->element('status_badge', ['status' => $tender->status]) ?></td>
                        <td class="text-end text-nowrap">
                            <?= $this->Html->link('Izmeni', ['action' => 'edit', $tender->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?= $this->Form->postLink(
                                'Obriši',
                                ['action' => 'delete', $tender->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'confirm' => 'Da li ste sigurni da želite da obrišete ovaj tender?',
                                ],
                            ) ?>
                        </td>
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
