<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Delatnosti (npr. Građevinarstvo, IT). Povezuju firme i tendere.
 */
class CreateIndustries extends BaseMigration
{
    public function change(): void
    {
        $this->table('industries')
            ->addColumn('name', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('slug', 'string', ['limit' => 100, 'null' => false])
            ->addIndex(['name'], ['unique' => true, 'name' => 'uq_industries_name'])
            ->addIndex(['slug'], ['unique' => true, 'name' => 'uq_industries_slug'])
            ->create();
    }
}
