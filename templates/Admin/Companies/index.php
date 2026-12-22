<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\Cake\Datasource\EntityInterface> $companies
 * @var array<int, string> $industries
 */
use App\Model\Table\CompaniesTable;

$this->assign('title', 'Administracija: firme');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Administracija: firme</h1>
    <?= $this->Html->link('Dodaj firmu', ['action' => 'add'], ['class' => 'btn btn-warning']) ?>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query']]) ?>
        <div class="row">
            <div class="col-md-5">
                <?= $this->Form->control('q', [
                    'label' => 'Naziv firme',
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
                <?= $this->Form->control('type', [
                    'label' => 'Tip',
                    'type' => 'select',
                    'options' => CompaniesTable::TYPES,
                    'empty' => 'Firme i naručioci',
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

<?php if ($companies->isEmpty()) : ?>
    <div class="alert alert-info">Nijedna firma ne odgovara zadatim filterima.</div>
<?php else : ?>
    <p class="text-muted small mb-2">
        <?= $this->Paginator->counter('Prikazano {{start}}–{{end}} od {{count}} rezultata') ?>
    </p>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle bg-white mb-0">
            <thead class="table-light">
                <tr>
                    <th><?= $this->Paginator->sort('Companies.name', 'Naziv') ?></th>
                    <th><?= $this->Paginator->sort('Industries.name', 'Delatnost') ?></th>
                    <th><?= $this->Paginator->sort('Companies.city', 'Grad') ?></th>
                    <th><?= $this->Paginator->sort('Companies.type', 'Tip') ?></th>
                    <th class="text-end">Akcije</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $company) : ?>
                    <tr>
                        <td>
                            <?= $this->Html->link($company->name, ['prefix' => false, 'controller' => 'Companies', 'action' => 'view', $company->id]) ?>
                        </td>
                        <td><?= h($company->industry->name ?? '–') ?></td>
                        <td><?= h($company->city) ?></td>
                        <td>
                            <span class="badge <?= $company->type === 'authority' ? 'text-bg-info' : 'text-bg-secondary' ?>">
                                <?= h(CompaniesTable::TYPES[$company->type] ?? $company->type) ?>
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <?= $this->Html->link('Izmeni', ['action' => 'edit', $company->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?= $this->Form->postLink(
                                'Obriši',
                                ['action' => 'delete', $company->id],
                                [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'confirm' => 'Da li ste sigurni da želite da obrišete firmu "' . $company->name . '"?',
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
