<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users tabela.
 *
 * @method \App\Model\Entity\User newEmptyEntity()
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 */
class UsersTable extends Table
{
    /**
     * @param array<string, mixed> $config Konfiguracija.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
    }

    /**
     * Email se pre validacije čisti (razmaci, mala slova).
     *
     * @param \Cake\Event\EventInterface $event Događaj.
     * @param \ArrayObject $data Podaci iz forme.
     * @param \ArrayObject $options Opcije.
     * @return void
     */
    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        if (isset($data['email']) && is_string($data['email'])) {
            $data['email'] = mb_strtolower(trim($data['email']));
        }
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('email', 'create', 'Email je obavezan.')
            ->notEmptyString('email', 'Email je obavezan.')
            ->email('email', false, 'Unesite ispravnu email adresu.')
            ->maxLength('email', 255, 'Email može imati najviše 255 karaktera.');

        // bcrypt ignoriše sve posle 72 bajta, pa gornja granica ima smisla.
        $validator
            ->requirePresence('password', 'create', 'Lozinka je obavezna.')
            ->notEmptyString('password', 'Lozinka je obavezna.')
            ->minLength('password', 8, 'Lozinka mora imati najmanje 8 karaktera.')
            ->maxLength('password', 72, 'Lozinka može imati najviše 72 karaktera.');

        $validator
            ->requirePresence('password_confirm', 'create', 'Potvrdite lozinku.')
            ->notEmptyString('password_confirm', 'Potvrdite lozinku.')
            ->sameAs('password_confirm', 'password', 'Lozinke se ne poklapaju.');

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules Pravila.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email'], [
            'message' => 'Ova email adresa je već registrovana.',
        ]), ['errorField' => 'email']);

        return $rules;
    }
}
