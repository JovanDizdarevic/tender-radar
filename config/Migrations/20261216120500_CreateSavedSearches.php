<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Sačuvane pretrage ("Moj radar"). Filteri se čuvaju kao JSON,
 * a `last_seen_at` pamti kad je korisnik poslednji put pogledao rezultate.
 */
class CreateSavedSearches extends BaseMigration
{
    public function change(): void
    {
        $this->table('saved_searches')
            ->addColumn('user_id', 'integer', ['null' => false])
            ->addColumn('name', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('filters', 'json', ['null' => false])
            ->addColumn('last_seen_at', 'datetime', ['null' => true, 'default' => null])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addColumn('modified', 'datetime', ['null' => false])
            ->addForeignKey('user_id', 'users', 'id', [
                'delete' => 'CASCADE',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_saved_searches_user',
            ])
            ->create();
    }
}
