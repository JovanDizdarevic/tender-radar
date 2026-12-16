<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Prijava, registracija i odjava korisnika.
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Prijava i registracija su javne; sve ostalo traži prijavljenog korisnika.
     *
     * @param \Cake\Event\EventInterface $event Događaj.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['login', 'register']);
    }

    /**
     * Prijava (email + lozinka).
     *
     * @return \Cake\Http\Response|null
     */
    public function login(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);

        $result = $this->Authentication->getResult();
        if ($result !== null && $result->isValid()) {
            if ($this->request->is('post')) {
                $this->Flash->success('Uspešno ste se prijavili.');
            }

            // Vraća korisnika na stranicu koju je tražio, ili na početnu.
            $target = $this->Authentication->getLoginRedirect() ?? '/';

            return $this->redirect($target);
        }

        if ($this->request->is('post')) {
            // Namerno ista poruka za pogrešan email i pogrešnu lozinku.
            $this->Flash->error('Pogrešan email ili lozinka.');
        }

        return null;
    }

    /**
     * Registracija novog korisnika. Nova uloga je uvek 'user'.
     *
     * @return \Cake\Http\Response|null
     */
    public function register(): ?Response
    {
        if ($this->Authentication->getIdentity() !== null) {
            return $this->redirect('/');
        }

        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            // Uloga se postavlja ovde, nikad iz podataka forme.
            $user->set('role', 'user');

            if ($this->Users->save($user)) {
                // Odmah prijavi korisnika posle registracije.
                $this->Authentication->setIdentity($user);
                $this->Flash->success('Nalog je napravljen. Dobrodošli!');

                return $this->redirect('/');
            }
            $this->Flash->error('Nalog nije sačuvan. Proverite polja označena crvenom bojom.');
        }

        $this->set(compact('user'));

        return null;
    }

    /**
     * Odjava. Samo preko POST zahteva (zaštita od odjave preko tuđeg linka).
     *
     * @return \Cake\Http\Response
     */
    public function logout(): Response
    {
        $this->request->allowMethod(['post']);

        $this->Authentication->logout();
        $this->Flash->success('Uspešno ste se odjavili.');

        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }
}
