<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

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
     * Čisti podatke iz forme pre validacije: skida razmake sa krajeva, a prazna
     * neobavezna polja pretvara u NULL (da se u bazi ne čuva prazan string).
     *
     * @param \Cake\Event\EventInterface $event Događaj.
     * @param \ArrayObject $data Podaci iz forme.
     * @param \ArrayObject $options Opcije.
     * @return void
     */
    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        foreach (['name', 'city', 'address', 'website'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }
        foreach (['address', 'website'] as $field) {
            if (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('name', 'create', 'Naziv je obavezan.')
            ->notEmptyString('name', 'Naziv je obavezan.')
            ->maxLength('name', 255, 'Naziv može imati najviše 255 karaktera.');

        $validator
            ->requirePresence('type', 'create', 'Izaberite tip.')
            ->notEmptyString('type', 'Izaberite tip.')
            ->inList('type', array_keys(self::TYPES), 'Nepoznat tip.');

        $validator
            ->requirePresence('industry_id', 'create', 'Izaberite delatnost.')
            ->notEmptyString('industry_id', 'Izaberite delatnost.')
            ->integer('industry_id', 'Izaberite delatnost.');

        $validator
            ->requirePresence('city', 'create', 'Grad je obavezan.')
            ->notEmptyString('city', 'Grad je obavezan.')
            ->maxLength('city', 100, 'Grad može imati najviše 100 karaktera.');

        $validator
            ->allowEmptyString('address')
            ->maxLength('address', 255, 'Adresa može imati najviše 255 karaktera.');

        $validator
            ->allowEmptyString('employees')
            ->integer('employees', 'Broj zaposlenih mora biti ceo broj.')
            ->greaterThanOrEqual('employees', 0, 'Broj zaposlenih ne može biti negativan.');

        $validator
            ->allowEmptyString('website')
            ->maxLength('website', 255, 'Sajt može imati najviše 255 karaktera.')
            ->add('website', 'httpScheme', [
                'rule' => fn($value): bool => is_string($value) && preg_match('~^https?://\S+$~i', $value) === 1,
                'message' => 'Sajt mora da počinje sa http:// ili https://.',
            ]);

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules Pravila.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add(
            $rules->existsIn('industry_id', 'Industries', 'Izabrana delatnost ne postoji.'),
            ['errorField' => 'industry_id'],
        );

        return $rules;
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
