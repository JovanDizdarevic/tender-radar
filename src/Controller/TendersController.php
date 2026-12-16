<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

/**
 * Pretraga i pregled tendera.
 *
 * @property \App\Model\Table\TendersTable $Tenders
 */
class TendersController extends AppController
{
    /**
     * Pregled tendera je javan: ne traži prijavu.
     *
     * @param \Cake\Event\EventInterface $event Događaj.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['index', 'view']);
    }

    /**
     * Lista tendera sa pretragom, filterima, sortiranjem i paginacijom.
     *
     * @return void
     */
    public function index(): void
    {
        $filters = $this->request->getQueryParams();

        $query = $this->Tenders
            ->find('filtered', filters: $filters)
            // Opis (dugačak tekst) se ne učitava u listi, samo na stranici tendera.
            ->select([
                'Tenders.id',
                'Tenders.title',
                'Tenders.city',
                'Tenders.estimated_value',
                'Tenders.currency',
                'Tenders.published_at',
                'Tenders.deadline_at',
                'Tenders.status',
                'Tenders.contracting_authority_id',
                'Tenders.industry_id',
            ])
            ->contain(['Industries', 'Authorities']);

        $tenders = $this->paginate($query, [
            'limit' => 20,
            'maxLimit' => 50,
            'order' => ['Tenders.published_at' => 'DESC'],
            // Samo ova polja se mogu koristiti za sortiranje preko URL-a.
            'sortableFields' => [
                'Tenders.title',
                'Tenders.city',
                'Tenders.estimated_value',
                'Tenders.published_at',
                'Tenders.deadline_at',
                'Tenders.status',
                'Industries.name',
                'Authorities.name',
            ],
        ]);

        $industries = $this->Tenders->Industries
            ->find('list', keyField: 'id', valueField: 'name')
            ->orderBy(['Industries.name' => 'ASC'])
            ->toArray();
        // Gradovi tendera su gradovi naručilaca, pa se uzimaju iz (manje) tabele firmi.
        $cities = $this->fetchTable('Companies')->listCities();

        // Ako se filtrira po naručiocu (link sa stranice firme), prikaži njegov naziv.
        $authority = null;
        $authorityId = filter_var($filters['authority_id'] ?? null, FILTER_VALIDATE_INT);
        if ($authorityId !== false && $authorityId > 0) {
            $authority = $this->fetchTable('Companies')
                ->find()
                ->select(['Companies.id', 'Companies.name'])
                ->where(['Companies.id' => $authorityId])
                ->first();
        }

        $this->set(compact('tenders', 'industries', 'cities', 'authority'));
    }

    /**
     * Stranica jednog tendera.
     *
     * @param string|null $id ID tendera.
     * @return void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Ako tender ne postoji.
     */
    public function view(?string $id = null): void
    {
        $tender = $this->Tenders->get($id, contain: ['Industries', 'Authorities']);

        $this->set(compact('tender'));
    }
}
