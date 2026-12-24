<?php

/**
 * inane-fw
 *
 * Inane Framework
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.5
 *
 * @author   Philip Michael Raab <philip@cathedral.co.za>
 * @package  inanepain\inane-fw
 * @category inane-fw
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Knot\Web;

use Inane\Http\Response;
use Inane\Mvc\AbstractController;
use Inane\Routing\Route;
use Inane\Session\SessionManager;
use Inane\Stdlib\Exception\RuntimeException;
use Inane\View\Model\HtmlModel;
use Knot\Db\Table\UsersTable;
use Knot\Session\UserSession;

use function array_first;
use function implode;

/**
 * Handles logging in, logging out and the user profile.
 */
class UserController extends AbstractController {
    use IdentifiesUser;

    /**
     * Looks up a demo user and redirects after login.
     *
     * @param array<string, mixed> $params Arbitrary matched route parameters.
     *
     * @return HtmlModel|Response
     *
     * @throws \Throwable If the database or session operation fails.
     */
    #[Route(path: '/login/{username}', name: 'login', extra: [
        'label' => 'Login',
        'title' => 'Login'
    ])]
    public function loginTask(array $params): HtmlModel|Response {
        $v = new Response(body: '', status: 302, headers: ['Location' => '/']);
        if (UserSession::has('uid')) return $v;

        if (!$this->serviceManager->getConfig()->get('db')) return new HtmlModel(
            ['username' => (string)$params['username'], 'message' => 'Configure a database to use demo login.'],
            ['status' => 503],
        );

        // Login creates a cookie for session remember me
        if ($u = $this->serviceManager->get(UsersTable::class)->find(['username', $params['username']])) {
            $u = array_first($u);
            // SessionManager::enableRememberMe();
            UserSession::set('uid', $u->id);
            UserSession::flash('notice', "Welcome $u->name!");

            return $v;
        }

        return new HtmlModel(['username' => (string)$params['username'], 'message' => 'No matching demo user was found.'], ['status' => 404]);
    }

    /**
     * Ends the current session.
     *
     * @param array<string, mixed> $params Arbitrary matched route parameters.
     *
     * @return HtmlModel
     *
     * @throws RuntimeException
     */
    #[Route(path: '/logout', name: 'logout', extra: [
        'label' => 'Logout',
        'title' => 'Logout'
    ])]
    public function logoutTask(array $params): HtmlModel {
        // Logout clears everything (including persistent cookie)
        SessionManager::destroy();

        return new HtmlModel();
    }

    /**
     * Shows the profile of the logged in user.
     *
     * @param array<string, mixed> $params Arbitrary matched route parameters.
     *
     * @return HtmlModel|Response
     *
     * @throws \Throwable If the database or session operation fails.
     */
    #[Route(path: '/profile', name: 'profile', extra: [
        'label' => 'Profile',
        'title' => 'Profile'
    ])]
    public function profileTask(array $params): HtmlModel|Response {
        $user = $this->getIdentity();
        if ($user === null) return new Response(body: '', status: 302, headers: ['Location' => '/']);

        return new HtmlModel([
            'name'       => $user->name,
            'username'   => $user->username,
            'email'      => $user->email,
            'department' => $user->department->name,
            'departmentDesc' => $user->department->desc,
            'role'       => $user->role->value,
            'groups'     => implode(', ', $user->groups),
        ]);
    }
}
