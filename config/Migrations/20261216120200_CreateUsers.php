<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Korisnici portala. Uloga: 'user' ili 'admin'.
 */
class CreateUsers extends BaseMigration
{
    public function change(): void
    {
        $this->table('users')
            ->addColumn('email', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('role', 'string', ['limit' => 20, 'null' => false, 'default' => 'user'])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addColumn('modified', 'datetime', ['null' => false])
            ->addIndex(['email'], ['unique' => true, 'name' => 'uq_users_email'])
            ->create();
    }
}
