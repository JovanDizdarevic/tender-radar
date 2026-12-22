<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Tender (javna nabavka).
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property int $contracting_authority_id
 * @property int $industry_id
 * @property string $city
 * @property string $estimated_value
 * @property string $currency
 * @property \Cake\I18n\DateTime $published_at
 * @property \Cake\I18n\DateTime $deadline_at
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\Datasource\EntityInterface|null $industry
 * @property \Cake\Datasource\EntityInterface|null $authority
 */
class Tender extends Entity
{
    /**
     * Polja koja se mogu popuniti iz forme (mass assignment).
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'title' => true,
        'description' => true,
        'contracting_authority_id' => true,
        'industry_id' => true,
        'city' => true,
        'estimated_value' => true,
        'currency' => true,
        'published_at' => true,
        'deadline_at' => true,
        'status' => true,
    ];
}
