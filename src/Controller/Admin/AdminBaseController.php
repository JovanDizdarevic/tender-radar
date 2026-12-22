<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Event\EventInterface;

/**
 * Osnova za sve kontrolere u /admin: dozvoljen pristup samo administratorima.
 *
 * Neprijavljen korisnik se prvo preusmerava na prijavu (to radi Authentication
 * komponenta), a prijavljen korisnik koji nije administrator dobija 403.
 */
abstract class AdminBaseController extends AppController
{
    /**
     * @param \Cake\Event\EventInterface $event Događaj.
     * @return void
     * @throws \Cake\Http\Exception\ForbiddenException Ako korisnik nije administrator.
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        if ($this->Authentication->getIdentity() !== null) {
            $this->requireAdmin();
        }
    }
}
