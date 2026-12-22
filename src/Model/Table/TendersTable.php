<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use DateTimeImmutable;

/**
 * Tenderi (javne nabavke).
 */
class TendersTable extends Table
{
    /** Status => prikazni naziv. */
    public const STATUSES = [
        'open' => 'Otvoren',
        'closed' => 'Zatvoren',
        'awarded' => 'Dodeljen',
    ];

    /** Dozvoljene valute. */
    public const CURRENCIES = ['RSD', 'EUR'];

    /**
     * @param array<string, mixed> $config Konfiguracija.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('tenders');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Industries', [
            'foreignKey' => 'industry_id',
            'joinType' => 'INNER',
        ]);
        // Naručilac je zapis iz tabele companies (tip 'authority').
        $this->belongsTo('Authorities', [
            'className' => 'Companies',
            'foreignKey' => 'contracting_authority_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Čisti podatke iz forme pre validacije (razmaci sa krajeva, prazan opis = NULL).
     *
     * @param \Cake\Event\EventInterface $event Događaj.
     * @param \ArrayObject $data Podaci iz forme.
     * @param \ArrayObject $options Opcije.
     * @return void
     */
    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        foreach (['title', 'description', 'city', 'estimated_value'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }
        if (isset($data['description']) && $data['description'] === '') {
            $data['description'] = null;
        }
        // Zarez kao decimalni separator ("1500,50") se prihvata kao tačka.
        if (isset($data['estimated_value']) && is_string($data['estimated_value'])) {
            $data['estimated_value'] = str_replace(',', '.', $data['estimated_value']);
        }
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('title', 'create', 'Naslov je obavezan.')
            ->notEmptyString('title', 'Naslov je obavezan.')
            ->maxLength('title', 255, 'Naslov može imati najviše 255 karaktera.');

        $validator
            ->allowEmptyString('description')
            ->maxLength('description', 20000, 'Opis je predugačak.');

        $validator
            ->requirePresence('contracting_authority_id', 'create', 'Izaberite naručioca.')
            ->notEmptyString('contracting_authority_id', 'Izaberite naručioca.')
            ->integer('contracting_authority_id', 'Izaberite naručioca.');

        $validator
            ->requirePresence('industry_id', 'create', 'Izaberite delatnost.')
            ->notEmptyString('industry_id', 'Izaberite delatnost.')
            ->integer('industry_id', 'Izaberite delatnost.');

        $validator
            ->requirePresence('city', 'create', 'Grad je obavezan.')
            ->notEmptyString('city', 'Grad je obavezan.')
            ->maxLength('city', 100, 'Grad može imati najviše 100 karaktera.');

        $validator
            ->requirePresence('estimated_value', 'create', 'Vrednost je obavezna.')
            ->notEmptyString('estimated_value', 'Vrednost je obavezna.')
            ->numeric('estimated_value', 'Vrednost mora biti broj.')
            ->greaterThanOrEqual('estimated_value', 0, 'Vrednost ne može biti negativna.')
            ->lessThan('estimated_value', 1000000000000, 'Vrednost je prevelika.');

        $validator
            ->requirePresence('currency', 'create', 'Izaberite valutu.')
            ->notEmptyString('currency', 'Izaberite valutu.')
            ->inList('currency', self::CURRENCIES, 'Nepoznata valuta.');

        $validator
            ->requirePresence('published_at', 'create', 'Datum objave je obavezan.')
            ->notEmptyDateTime('published_at', 'Datum objave je obavezan.')
            // Ne koristi se Validator::dateTime(): ono traži razmak između datuma i
            // vremena, a polje datetime-local šalje "2026-12-20T10:00".
            ->add('published_at', 'validDateTime', [
                'rule' => fn($value): bool => is_string($value) && strtotime($value) !== false,
                'message' => 'Unesite ispravan datum objave.',
            ]);

        $validator
            ->requirePresence('deadline_at', 'create', 'Rok je obavezan.')
            ->notEmptyDateTime('deadline_at', 'Rok je obavezan.')
            ->add('deadline_at', 'validDateTime', [
                'rule' => fn($value): bool => is_string($value) && strtotime($value) !== false,
                'message' => 'Unesite ispravan rok.',
            ])
            ->add('deadline_at', 'afterPublished', [
                'rule' => function ($value, array $context): bool {
                    $published = $context['data']['published_at'] ?? null;
                    if (!is_string($value) || !is_string($published)) {
                        return true; // ostale provere prijavljuju neispravan unos
                    }
                    $deadlineTs = strtotime($value);
                    $publishedTs = strtotime($published);
                    if ($deadlineTs === false || $publishedTs === false) {
                        return true;
                    }

                    return $deadlineTs > $publishedTs;
                },
                'message' => 'Rok mora biti posle datuma objave.',
            ]);

        $validator
            ->requirePresence('status', 'create', 'Izaberite status.')
            ->notEmptyString('status', 'Izaberite status.')
            ->inList('status', array_keys(self::STATUSES), 'Nepoznat status.');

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

        // Naručilac mora da postoji i da bude firma tipa 'authority'.
        $rules->add(
            function (EntityInterface $entity): bool {
                $authority = $this->Authorities->find()
                    ->select(['Authorities.id'])
                    ->where([
                        'Authorities.id' => $entity->get('contracting_authority_id'),
                        'Authorities.type' => 'authority',
                    ])
                    ->first();

                return $authority !== null;
            },
            'authorityType',
            [
                'errorField' => 'contracting_authority_id',
                'message' => 'Izaberite naručioca (firma tipa "Naručilac").',
            ],
        );

        return $rules;
    }

    /**
     * Filtrira tendere po parametrima iz pretrage. Nepoznati ključevi i
     * neispravne vrednosti se ignorišu, pa je bezbedno proslediti ceo query string.
     *
     * Podržani ključevi:
     * - q: tekst (traži se u naslovu i opisu)
     * - industry_id, authority_id: ID delatnosti, odnosno naručioca
     * - city: grad
     * - status: open, closed ili awarded
     * - value_min, value_max: raspon procenjene vrednosti
     * - deadline_from, deadline_to: raspon roka (Y-m-d, krajnji datum je uključen)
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
            $query->where([
                'OR' => [
                    'Tenders.title LIKE' => $like,
                    'Tenders.description LIKE' => $like,
                ],
            ]);
        }

        $industryId = filter_var($filters['industry_id'] ?? null, FILTER_VALIDATE_INT);
        if ($industryId !== false && $industryId > 0) {
            $query->where(['Tenders.industry_id' => $industryId]);
        }

        $authorityId = filter_var($filters['authority_id'] ?? null, FILTER_VALIDATE_INT);
        if ($authorityId !== false && $authorityId > 0) {
            $query->where(['Tenders.contracting_authority_id' => $authorityId]);
        }

        $city = $filters['city'] ?? null;
        if (is_string($city) && $city !== '') {
            $query->where(['Tenders.city' => $city]);
        }

        $status = $filters['status'] ?? null;
        if (is_string($status) && array_key_exists($status, self::STATUSES)) {
            $query->where(['Tenders.status' => $status]);
        }

        $min = $this->parseAmount($filters['value_min'] ?? null);
        if ($min !== null) {
            $query->where(['Tenders.estimated_value >=' => $min]);
        }
        $max = $this->parseAmount($filters['value_max'] ?? null);
        if ($max !== null) {
            $query->where(['Tenders.estimated_value <=' => $max]);
        }

        $from = $this->parseDate($filters['deadline_from'] ?? null);
        if ($from !== null) {
            $query->where(['Tenders.deadline_at >=' => $from->format('Y-m-d') . ' 00:00:00']);
        }
        $to = $this->parseDate($filters['deadline_to'] ?? null);
        if ($to !== null) {
            $query->where(['Tenders.deadline_at <=' => $to->format('Y-m-d') . ' 23:59:59']);
        }

        return $query;
    }

    /**
     * @param mixed $value Vrednost iz forme.
     * @return float|null Nenegativan iznos ili null ako vrednost nije ispravna.
     */
    private function parseAmount(mixed $value): ?float
    {
        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            return null;
        }
        $amount = filter_var($value, FILTER_VALIDATE_FLOAT);
        if ($amount === false || !is_finite($amount) || $amount < 0) {
            return null;
        }

        return $amount;
    }

    /**
     * @param mixed $value Datum u formatu Y-m-d.
     * @return \DateTimeImmutable|null Datum ili null ako vrednost nije ispravna.
     */
    private function parseDate(mixed $value): ?DateTimeImmutable
    {
        if (!is_string($value) || $value === '') {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        // Odbacuje i nepostojeće datume poput 2026-02-31.
        if ($date === false || $date->format('Y-m-d') !== $value) {
            return null;
        }

        return $date;
    }
}
