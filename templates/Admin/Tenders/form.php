<?php
/**
 * Forma za dodavanje i izmenu tendera (koristi je i add i edit).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tender $tender
 * @var array<int, string> $authorities
 * @var array<int, string> $industries
 * @var array<string, string> $cities
 */
use App\Model\Table\TendersTable;

$isEdit = !$tender->isNew();
$this->assign('title', $isEdit ? 'Izmena tendera' : 'Novi tender');
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?= $this->Html->link('Administracija: tenderi', ['action' => 'index']) ?></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $isEdit ? 'Izmena' : 'Novi tender' ?></li>
    </ol>
</nav>

<div class="row">
    <div class="col-lg-9">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4"><?= $isEdit ? 'Izmena tendera' : 'Novi tender' ?></h1>

                <?= $this->Form->create($tender) ?>
                <?= $this->Form->control('title', ['label' => 'Naslov', 'required' => true, 'maxlength' => 255]) ?>
                <?= $this->Form->control('description', [
                    'label' => 'Opis (nije obavezno)',
                    'type' => 'textarea',
                    'rows' => 6,
                ]) ?>

                <div class="row">
                    <div class="col-md-6">
                        <?= $this->Form->control('contracting_authority_id', [
                            'label' => 'Naručilac',
                            'type' => 'select',
                            'options' => $authorities,
                            'empty' => 'Izaberite naručioca',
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
                    <div class="col-md-4">
                        <?= $this->Form->control('city', [
                            'label' => 'Grad',
                            'maxlength' => 100,
                            'list' => 'city-options',
                            'autocomplete' => 'off',
                        ]) ?>
                        <datalist id="city-options">
                            <?php foreach ($cities as $city) : ?>
                                <option value="<?= h($city) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="col-md-5">
                        <?= $this->Form->control('estimated_value', [
                            'label' => 'Procenjena vrednost',
                            'type' => 'number',
                            'min' => 0,
                            'step' => '0.01',
                        ]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $this->Form->control('currency', [
                            'label' => 'Valuta',
                            'type' => 'select',
                            'options' => array_combine(TendersTable::CURRENCIES, TendersTable::CURRENCIES),
                        ]) ?>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <?= $this->Form->control('published_at', ['label' => 'Objavljen']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $this->Form->control('deadline_at', ['label' => 'Rok za ponude']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $this->Form->control('status', [
                            'label' => 'Status',
                            'type' => 'select',
                            'options' => TendersTable::STATUSES,
                        ]) ?>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <?= $this->Form->button($isEdit ? 'Sačuvaj izmene' : 'Dodaj tender', ['class' => 'btn btn-primary']) ?>
                    <?= $this->Html->link('Otkaži', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>
