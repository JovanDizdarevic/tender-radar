<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Tenderi. Namerno nema indeksa za pretragu (grad, status, vrednost, datumi,
 * tekst): njih dodajemo kasnije posebnom migracijom, da se vidi razlika
 * u brzini pre i posle. Strani ključevi ipak dobijaju automatski indeks.
 */
class CreateTenders extends BaseMigration
{
    public function change(): void
    {
        $this->table('tenders')
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('description', 'text', ['null' => true, 'default' => null])
            ->addColumn('contracting_authority_id', 'integer', ['null' => false])
            ->addColumn('industry_id', 'integer', ['null' => false])
            ->addColumn('city', 'string', ['limit' => 100, 'null' => false])
            ->addColumn('estimated_value', 'decimal', ['precision' => 15, 'scale' => 2, 'null' => false, 'default' => 0])
            ->addColumn('currency', 'string', ['limit' => 3, 'null' => false, 'default' => 'RSD'])
            ->addColumn('published_at', 'datetime', ['null' => false])
            ->addColumn('deadline_at', 'datetime', ['null' => false])
            ->addColumn('status', 'string', ['limit' => 20, 'null' => false, 'default' => 'open'])
            ->addColumn('created', 'datetime', ['null' => false])
            ->addColumn('modified', 'datetime', ['null' => false])
            ->addForeignKey('contracting_authority_id', 'companies', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_tenders_authority',
            ])
            ->addForeignKey('industry_id', 'industries', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'NO_ACTION',
                'constraint' => 'fk_tenders_industry',
            ])
            ->create();
    }
}
