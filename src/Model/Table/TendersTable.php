<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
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
