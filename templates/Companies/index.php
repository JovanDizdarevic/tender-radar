<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\Cake\Datasource\EntityInterface> $companies
 * @var array<int, string> $industries
 * @var array<string, string> $cities
 */
use App\Model\Table\CompaniesTable;

$this->assign('title', 'Katalog firmi');
?>
<h1 class="h3 mb-3">Katalog firmi</h1>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query']]) ?>
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <?= $this->Form->control('q', [
                    'label' => 'Naziv firme',
                    'type' => 'search',
                    'placeholder' => 'npr. Dunav',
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
            <div class="col-md-6 col-lg-3">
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
                    <th class="text-end"><?= $this->Paginator->sort('Companies.employees', 'Zaposleni') ?></th>
                    <th>Tip</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $company) : ?>
                    <tr>
                        <td>
                            <?= $this->Html->link($company->name, ['action' => 'view', $company->id]) ?>
                        </td>
                        <td><?= h($company->industry->name ?? '–') ?></td>
                        <td><?= h($company->city) ?></td>
                        <td class="text-end">
                            <?= $company->employees !== null ? number_format((int)$company->employees, 0, ',', '.') : '–' ?>
                        </td>
                        <td>
                            <?php if ($company->type === 'authority') : ?>
                                <span class="badge text-bg-info"><?= h(CompaniesTable::TYPES['authority']) ?></span>
                            <?php else : ?>
                                <span class="badge text-bg-secondary"><?= h(CompaniesTable::TYPES['company']) ?></span>
                            <?php endif; ?>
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
