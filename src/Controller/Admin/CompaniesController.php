<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;

/**
 * Administracija firmi i naručilaca (samo za administratore).
 *
 * @property \App\Model\Table\CompaniesTable $Companies
 */
class CompaniesController extends AdminBaseController
{
    /**
     * Lista firmi sa pretragom, filterima i paginacijom.
     *
     * @return void
     */
    public function index(): void
    {
        $query = $this->Companies
            ->find('filtered', filters: $this->request->getQueryParams())
            ->contain(['Industries']);

        $companies = $this->paginate($query, [
            'limit' => 25,
            'maxLimit' => 50,
            'order' => ['Companies.name' => 'ASC'],
            'sortableFields' => [
                'Companies.name',
                'Companies.city',
                'Companies.employees',
                'Companies.type',
                'Industries.name',
            ],
        ]);

        $this->set(compact('companies'));
        $this->set('industries', $this->industryOptions());
    }

    /**
     * Dodavanje nove firme.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $company = $this->Companies->newEmptyEntity();
        $company->set('type', 'company', ['guard' => false]);

        if ($this->request->is('post')) {
            $company = $this->Companies->patchEntity($company, $this->request->getData());
            if ($this->Companies->save($company)) {
                $this->Flash->success('Firma je sačuvana.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Firma nije sačuvana. Proverite polja označena crvenom bojom.');
        }

        $this->set(compact('company'));
        $this->set('industries', $this->industryOptions());

        return $this->render('form');
    }

    /**
     * Izmena postojeće firme.
     *
     * @param string|null $id ID firme.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException Ako firma ne postoji.
     */
    public function edit(?string $id = null): ?Response
    {
        $company = $this->Companies->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $company = $this->Companies->patchEntity($company, $this->request->getData());
            if ($this->Companies->save($company)) {
                $this->Flash->success('Izmene su sačuvane.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Izmene nisu sačuvane. Proverite polja označena crvenom bojom.');
        }

        $this->set(compact('company'));
        $this->set('industries', $this->industryOptions());

        return $this->render('form');
    }

    /**
     * Brisanje firme. Samo preko POST/DELETE zahteva. Naručilac koji ima tendere
     * se ne briše (strani ključ bi to ionako odbio), korisnik dobija jasnu poruku.
     *
     * @param string|null $id ID firme.
     * @return \Cake\Http\Response
     */
    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $company = $this->Companies->get($id);

        $tenderCount = $this->fetchTable('Tenders')
            ->find()
            ->where(['Tenders.contracting_authority_id' => $company->id])
            ->count();

        if ($tenderCount > 0) {
            $this->Flash->error(sprintf(
                'Firma "%s" ne može da se obriše jer je naručilac za %d tendera. Prvo obrišite te tendere.',
                $company->name,
                $tenderCount,
            ));
        } elseif ($this->Companies->delete($company)) {
            $this->Flash->success('Firma je obrisana.');
        } else {
            $this->Flash->error('Firma nije obrisana. Pokušajte ponovo.');
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * @return array<int, string> id delatnosti => naziv
     */
    private function industryOptions(): array
    {
        return $this->Companies->Industries
            ->find('list', keyField: 'id', valueField: 'name')
            ->orderBy(['Industries.name' => 'ASC'])
            ->toArray();
    }
}
