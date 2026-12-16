<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Katalog firmi. Kolona `type` razlikuje obične firme ('company')
 * od naručilaca tendera ('authority'). Svi podaci su izmišljeni.
 */
class CreateCompanies extends BaseMigration
{
    public function change(): void
    {
        $this->table('companies')
            ->addColumn('name', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('type', 'string', ['limit' => 20, 'null' => false, 'default' => 'company'])
            ->addColumn('industry_id', 'integer', ['null' => false])
            ->addColumn('city', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('address', 'string', ['limit' => 255, 'null' => true, 'default' => null])
            ->addColumn('employees', 'integer', ['null' => true, 'default' => null])
            ->addColumn('website', 'string', ['limit' => 255, 'null' => true, 'default' => null])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addColumn('modified', 'datetime', ['null' => false])
            ->addForeignKey('industry_id', 'industries', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_companies_industry',
            ])
            ->create();
    }
}
