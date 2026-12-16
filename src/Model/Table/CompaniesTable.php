<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;

/**
 * Firme i naručioci tendera.
 */
class CompaniesTable extends Table
{
    /** Tip zapisa => prikazni naziv. */
    public const TYPES = [
        'company' => 'Firma',
        'authority' => 'Naručilac',
    ];

    /**
     * @param array<string, mixed> $config Konfiguracija.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('companies');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Industries', [
            'foreignKey' => 'industry_id',
            'joinType' => 'INNER',
        ]);
        // Tenderi u kojima je ova firma naručilac.
        $this->hasMany('Tenders', [
            'foreignKey' => 'contracting_authority_id',
        ]);
    }

    /**
     * Filtrira firme po parametrima iz pretrage. Nepoznati ključevi se ignorišu,
     * a vrednosti se proveravaju, pa je bezbedno proslediti ceo query string.
     *
     * Podržani ključevi: q (deo naziva), industry_id, city, type.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Upit.
     * @param array<string, mixed> $filters Filteri.
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findFiltered(SelectQuery $query, array $filters = []): SelectQuery
    {
        $q = trim((string)($filters['q'] ?? ''));
        if ($q !== '') {
            // Specijalni LIKE karakteri se escape-uju da bi se tražili doslovno.
            $like = '%' . addcslashes($q, '\\%_') . '%';
            $query->where(['Companies.name LIKE' => $like]);
        }

        $industryId = filter_var($filters['industry_id'] ?? null, FILTER_VALIDATE_INT);
        if ($industryId !== false && $industryId > 0) {
            $query->where(['Companies.industry_id' => $industryId]);
        }

        $city = $filters['city'] ?? null;
        if (is_string($city) && $city !== '') {
            $query->where(['Companies.city' => $city]);
        }

        $type = $filters['type'] ?? null;
        if (is_string($type) && array_key_exists($type, self::TYPES)) {
            $query->where(['Companies.type' => $type]);
        }

        return $query;
    }

    /**
     * Svi gradovi koji se pojavljuju u katalogu, za padajuću listu.
     *
     * @return array<string, string> grad => grad
     */
    public function listCities(): array
    {
        $cities = $this->find()
            ->select(['city'])
            ->distinct(['city'])
            ->orderBy(['city' => 'ASC'])
            ->all()
            ->extract('city')
            ->toList();

        return array_combine($cities, $cities);
    }
}
