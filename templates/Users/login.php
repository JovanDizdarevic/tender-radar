<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Prijava');
?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Prijava</h1>

                <?= $this->Form->create(null) ?>
                <?= $this->Form->control('email', [
                    'label' => 'Email',
                    'type' => 'email',
                    'required' => true,
                    'autofocus' => true,
                    'autocomplete' => 'username',
                ]) ?>
                <?= $this->Form->control('password', [
                    'label' => 'Lozinka',
                    'type' => 'password',
                    'required' => true,
                    'autocomplete' => 'current-password',
                ]) ?>
                <?= $this->Form->button('Prijavi se', ['class' => 'btn btn-primary w-100']) ?>
                <?= $this->Form->end() ?>

                <p class="mt-3 mb-0 text-muted small">
                    Nemaš nalog?
                    <?= $this->Html->link('Registruj se', ['controller' => 'Users', 'action' => 'register']) ?>
                </p>
            </div>
        </div>
    </div>
</div>
