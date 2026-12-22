<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;
use Cake\I18n\DateTime;

/**
 * Administracija tendera (samo za administratore).
 *
 * @property \App\Model\Table\TendersTable $Tenders
 */
class TendersController extends AdminBaseController
{
    /**
     * Lista tendera sa pretragom, filterima i paginacijom.
     *
     * @return void
     */
    public function index(): void
    {
        $query = $this->Tenders
            ->find('filtered', filters: $this->request->getQueryParams())
            ->select([
                'Tenders.id',
                'Tenders.title',
                'Tenders.city',
                'Tenders.estimated_value',
                'Tenders.currency',
                'Tenders.deadline_at',
                'Tenders.status',
                'Tenders.contracting_authority_id',
                'Tenders.industry_id',
            ])
            ->contain(['Industries', 'Authorities']);

        $tenders = $this->paginate($query, [
            'limit' => 25,
            'maxLimit' => 50,
            'order' => ['Tenders.id' => 'DESC'],
            'sortableFields' => [
                'Tenders.id',
                'Tenders.title',
                'Tenders.estimated_value',
                'Tenders.deadline_at',
                'Tenders.status',
                'Industries.name',
                'Authorities.name',
            ],
        ]);

        $this->set(compact('tenders'));
        $this->set('industries', $this->industryOptions());
    }

    /**
     * Dodavanje novog tendera.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $tender = $this->Tenders->newEmptyEntity();
        $now = DateTime::now();
        $tender->set([
            'status' => 'open',
            'currency' => 'RSD',
            'published_at' => $now,
            'deadline_at' => $now->addDays(30),
        ], ['guard' => false]);

        if ($this->request->is('post')) {
            $tender = $this->Tenders->patchEntity($tender, $this->request->getData());
            if ($this->Tenders->save($tender)) {
                $this->Flash->success('Tender je sačuvan.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Tender nije sačuvan. Proverite polja označena crvenom bojom.');
        }

        $this->setFormVars($tender);

        return $this->render('form');
    }

    /**
     * Izmena postojećeg tendera.
     *
     * @param string|null $id ID tendera.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Ako tender ne postoji.
     */
    public function edit(?string $id = null): ?Response
    {
        $tender = $this->Tenders->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $tender = $this->Tenders->patchEntity($tender, $this->request->getData());
            if ($this->Tenders->save($tender)) {
                $this->Flash->success('Izmene su sačuvane.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Izmene nisu sačuvane. Proverite polja označena crvenom bojom.');
        }

        $this->setFormVars($tender);

        return $this->render('form');
    }

    /**
     * Brisanje tendera. Samo preko POST/DELETE zahteva.
     *
     * @param string|null $id ID tendera.
     * @return \Cake\Http\Response
     */
    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $tender = $this->Tenders->get($id);
        if ($this->Tenders->delete($tender)) {
            $this->Flash->success('Tender je obrisan.');
        } else {
            $this->Flash->error('Tender nije obrisan. Pokušajte ponovo.');
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Podaci za padajuće liste u formi.
     *
     * @param \Cake\Datasource\EntityInterface $tender Tender koji se uređuje.
     * @return void
     */
    private function setFormVars($tender): void
    {
        $authorities = $this->Tenders->Authorities
            ->find('list', keyField: 'id', valueField: 'name')
            ->where(['Authorities.type' => 'authority'])
            ->orderBy(['Authorities.name' => 'ASC'])
            ->toArray();
        $cities = $this->fetchTable('Companies')->listCities();

        $this->set(compact('tender', 'authorities', 'cities'));
        $this->set('industries', $this->industryOptions());
    }

    /**
     * @return array<int, string> id delatnosti => naziv
     */
    private function industryOptions(): array
    {
        return $this->Tenders->Industries
            ->find('list', keyField: 'id', valueField: 'name')
            ->orderBy(['Industries.name' => 'ASC'])
            ->toArray();
    }
}
