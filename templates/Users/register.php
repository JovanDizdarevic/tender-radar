<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Registracija');
?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Registracija</h1>

                <?= $this->Form->create($user) ?>
                <?= $this->Form->control('email', [
                    'label' => 'Email',
                    'type' => 'email',
                    'required' => true,
                    'autofocus' => true,
                    'autocomplete' => 'username',
                ]) ?>
                <?= $this->Form->control('password', [
                    'label' => 'Lozinka (najmanje 8 karaktera)',
                    'type' => 'password',
                    'required' => true,
                    'autocomplete' => 'new-password',
                ]) ?>
                <?= $this->Form->control('password_confirm', [
                    'label' => 'Potvrda lozinke',
                    'type' => 'password',
                    'required' => true,
                    'autocomplete' => 'new-password',
                ]) ?>
                <?= $this->Form->button('Napravi nalog', ['class' => 'btn btn-primary w-100']) ?>
                <?= $this->Form->end() ?>

                <p class="mt-3 mb-0 text-muted small">
                    Već imaš nalog?
                    <?= $this->Html->link('Prijavi se', ['controller' => 'Users', 'action' => 'login']) ?>
                </p>
            </div>
        </div>
    </div>
</div>
