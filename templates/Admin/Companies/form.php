<?php
/**
 * Forma za dodavanje i izmenu firme (koristi je i add i edit).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Company $company
 * @var array<int, string> $industries
 */
use App\Model\Table\CompaniesTable;

$isEdit = !$company->isNew();
$this->assign('title', $isEdit ? 'Izmena firme' : 'Nova firma');
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?= $this->Html->link('Administracija: firme', ['action' => 'index']) ?></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $isEdit ? 'Izmena' : 'Nova firma' ?></li>
    </ol>
</nav>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4"><?= $isEdit ? 'Izmena firme' : 'Nova firma' ?></h1>

                <?= $this->Form->create($company) ?>
                <?= $this->Form->control('name', ['label' => 'Naziv', 'required' => true, 'maxlength' => 255]) ?>
                <div class="row">
                    <div class="col-md-6">
                        <?= $this->Form->control('type', [
                            'label' => 'Tip',
                            'type' => 'select',
                            'options' => CompaniesTable::TYPES,
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('industry_id', [
                            'label' => 'Delatnost',
                            'type' => 'select',
                            'options' => $industries,
                            'empty' => 'Izaberite delatnost',
                        ]) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?= $this->Form->control('city', ['label' => 'Grad', 'maxlength' => 100]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('address', ['label' => 'Adresa (nije obavezno)', 'maxlength' => 255]) ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?= $this->Form->control('employees', [
                            'label' => 'Broj zaposlenih (nije obavezno)',
                            'type' => 'number',
                            'min' => 0,
                            'step' => 1,
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('website', [
                            'label' => 'Sajt (nije obavezno)',
                            'type' => 'text',
                            'placeholder' => 'https://www.primer.example',
                            'maxlength' => 255,
                        ]) ?>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <?= $this->Form->button($isEdit ? 'Sačuvaj izmene' : 'Dodaj firmu', ['class' => 'btn btn-primary']) ?>
                    <?= $this->Html->link('Otkaži', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>
