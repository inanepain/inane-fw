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
 * PHP version 8.6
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

use Inane\Http\HttpMethod;
use Inane\Http\Response;
use Inane\Mvc\AbstractController;
use Inane\Routing\Route;
use Inane\Session\SessionManager;
use Inane\Stdlib\Exception\RuntimeException;
use Inane\View\Model\HtmlModel;
use Knot\Db\Table\UsersTable;
use Knot\Session\Authenticator;
use Knot\Session\UserSession;

use function bin2hex;
use function hash_equals;
use function implode;
use function is_string;
use function random_bytes;
use function trim;

/**
 * Handles logging in, logging out and the user profile.
 *
 * @version $Version$
 */
class UserController extends AbstractController {
    use IdentifiesUser;

    /**
     * Shows the login form and logs the user in when it is submitted.
     *
     * @param array<string, mixed> $params Arbitrary matched route parameters.
     *
     * @return HtmlModel|Response
     *
     * @throws \Throwable If the database or session operation fails.
     */
    #[Route(path: '/login', name: 'login', methods: [HttpMethod::Get, HttpMethod::Post], extra: [
        'label' => 'Login',
        'title' => 'Login'
    ])]
    public function loginTask(array $params): HtmlModel|Response {
        $home = new Response(body: '', status: 302, headers: ['Location' => '/']);
        if (UserSession::has('uid')) return $home;

        if (!$this->serviceManager->getConfig()->get('db')) return $this->loginForm(message: 'Configure a database to log in.', status: 503);

        if ($this->request->getHttpMethod() !== HttpMethod::Post) return $this->loginForm();

        $post = $this->request->getPost();
        $field = static fn(string $name): string => is_string($value = $post->get($name, '')) ? $value : '';
        $username = trim($field('username'));

        if (!UserSession::has('csrf') || !hash_equals(UserSession::get('csrf'), $field('csrf')))
            return $this->loginForm($username, 'The form has expired, please try again.', 403);

        $user = new Authenticator($this->serviceManager->get(UsersTable::class))->authenticate($username, $field('password'));
        if ($user === null) return $this->loginForm($username, 'Invalid username or password.', 401);

        // A new id prevents session fixation.
        UserSession::regenerate();
        UserSession::delete('csrf');
        UserSession::set('uid', $user->id);
        UserSession::flash('notice', "Welcome $user->name!");

        return $home;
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

    /**
     * Builds the login page.
     *
     * @param string $username Username to fill in.
     * @param string $message  Error shown above the form.
     * @param int    $status   Response status.
     *
     * @return HtmlModel
     *
     * @throws \Throwable If the session operation fails.
     */
    private function loginForm(string $username = '', string $message = '', int $status = 200): HtmlModel {
        if (!UserSession::has('csrf')) UserSession::set('csrf', bin2hex(random_bytes(32)));

        return new HtmlModel(
            ['username' => $username, 'message' => $message, 'csrf' => UserSession::get('csrf')],
            ['status' => $status],
        );
    }
}
