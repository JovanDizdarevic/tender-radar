<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

/**
 * Delatnosti (npr. Građevinarstvo, Zdravstvo).
 */
class IndustriesTable extends Table
{
    /**
     * @param array<string, mixed> $config Konfiguracija.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('industries');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('Companies', [
            'foreignKey' => 'industry_id',
        ]);
        $this->hasMany('Tenders', [
            'foreignKey' => 'industry_id',
        ]);
    }
}
