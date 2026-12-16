<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

/**
 * Katalog firmi i naručilaca.
 *
 * @property \App\Model\Table\CompaniesTable $Companies
 */
class CompaniesController extends AppController
{
    /**
     * Katalog je javan: pregled ne traži prijavu.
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
     * Lista firmi sa pretragom, filterima, sortiranjem i paginacijom.
     *
     * @return void
     */
    public function index(): void
    {
        $filters = $this->request->getQueryParams();

        $query = $this->Companies
            ->find('filtered', filters: $filters)
            ->contain(['Industries']);

        $companies = $this->paginate($query, [
            'limit' => 20,
            'maxLimit' => 50,
            'order' => ['Companies.name' => 'ASC'],
            // Samo ova polja se mogu koristiti za sortiranje preko URL-a.
            'sortableFields' => [
                'Companies.name',
                'Companies.city',
                'Companies.employees',
                'Industries.name',
            ],
        ]);

        $industries = $this->Companies->Industries
            ->find('list', keyField: 'id', valueField: 'name')
            ->orderBy(['Industries.name' => 'ASC'])
            ->toArray();
        $cities = $this->Companies->listCities();

        $this->set(compact('companies', 'industries', 'cities'));
    }

    /**
     * Stranica firme. Za naručioce prikazuje i njihove poslednje tendere.
     *
     * @param string|null $id ID firme.
     * @return void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Ako firma ne postoji.
     */
    public function view(?string $id = null): void
    {
        $company = $this->Companies->get($id, contain: ['Industries']);

        $tenders = null;
        $tenderCount = 0;
        if ($company->type === 'authority') {
            $tendersTable = $this->fetchTable('Tenders');
            $base = $tendersTable->find()
                ->where(['Tenders.contracting_authority_id' => $company->id]);

            $tenderCount = $base->count();
            $tenders = $base
                ->contain(['Industries'])
                ->orderBy(['Tenders.published_at' => 'DESC'])
                ->limit(10)
                ->all();
        }

        $this->set(compact('company', 'tenders', 'tenderCount'));
    }
}
