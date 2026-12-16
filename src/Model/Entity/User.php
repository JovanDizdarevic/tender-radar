<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * User entitet.
 *
 * @property int $id
 * @property string $email
 * @property string $password
 * @property string $role
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 */
class User extends Entity
{
    /**
     * Polja koja se mogu popuniti iz forme (mass assignment).
     * `role` NIJE na listi namerno: korisnik ne sme sam sebi da postavi ulogu.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'email' => true,
        'password' => true,
        'password_confirm' => true,
    ];

    /**
     * Polja koja se ne prikazuju u toArray() i JSON-u.
     *
     * @var list<string>
     */
    protected array $_hidden = [
        'password',
    ];

    /**
     * Lozinka se uvek čuva kao bcrypt heš, nikad kao običan tekst.
     *
     * @param string $password Lozinka u običnom tekstu.
     * @return string|null
     */
    protected function _setPassword(string $password): ?string
    {
        if ($password === '') {
            return null;
        }

        return (new DefaultPasswordHasher())->hash($password);
    }

    /**
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->get('role') === 'admin';
    }
}
