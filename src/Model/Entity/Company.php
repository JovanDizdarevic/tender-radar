<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Firma ili naručilac tendera.
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property int $industry_id
 * @property string $city
 * @property string|null $address
 * @property int|null $employees
 * @property string|null $website
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\Datasource\EntityInterface|null $industry
 */
class Company extends Entity
{
    /**
     * Polja koja se mogu popuniti iz forme (mass assignment).
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'type' => true,
        'industry_id' => true,
        'city' => true,
        'address' => true,
        'employees' => true,
        'website' => true,
    ];
}
