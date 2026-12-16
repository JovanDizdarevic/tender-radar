<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     3.0.0
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\View;

use Cake\View\View;

/**
 * Application View
 *
 * Your application's default view class
 *
 * @link https://book.cakephp.org/5/en/views.html#the-app-view
 *
 * @property \Authentication\View\Helper\IdentityHelper $Identity
 */
class AppView extends View
{
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like adding helpers.
     *
     * e.g. `$this->addHelper('Html');`
     *
     * @return void
     */
    public function initialize(): void
    {
        // $this->Identity: isLoggedIn(), get('email') i sl. u šablonima.
        $this->addHelper('Authentication.Identity');

        // Bootstrap 5 šabloni za forme (config/app_form.php).
        $this->addHelper('Form', ['templates' => 'app_form']);

        // Bootstrap 5 paginacija (config/app_paginator.php).
        $this->addHelper('Paginator', ['templates' => 'app_paginator']);
    }
}
