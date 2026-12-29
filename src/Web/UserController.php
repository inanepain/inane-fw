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

use Inane\Auth\TwoFactor\Token;
use Inane\Http\HttpMethod;
use Inane\Http\Response;
use Inane\Mvc\AbstractController;
use Inane\Routing\Route;
use Inane\Session\SessionManager;
use Inane\Stdlib\Exception\RuntimeException;
use Inane\View\Model\HtmlModel;
use Knot\Db\Entity\User;
use Knot\Db\Table\UsersTable;
use Knot\Session\Authenticator;
use Knot\Session\LoginChallenge;
use Knot\Session\LoginChallengePhase;
use Knot\Session\OtpAttemptLimiter;
use Knot\Session\OtpAuthenticator;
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
        $home = new Response(body: '', status: 302, headers: ['Location' => '/', 'Cache-Control' => 'no-store']);
        if (UserSession::has('uid')) return $home;

        if (!$this->serviceManager->getConfig()->get('db')) return $this->loginForm(message: 'Configure a database to log in.', status: 503);

        $hadChallenge = UserSession::has(LoginChallenge::SESSION_KEY);
        $challenge = LoginChallenge::current();
        $challengeExpired = $hadChallenge && $challenge === null;
        if ($this->request->getHttpMethod() !== HttpMethod::Post) {
            if ($challenge?->phase === LoginChallengePhase::Enrolment) return $this->enrolmentForm($challenge);

            return $this->loginForm(
                message: $challengeExpired ? 'The login challenge expired. Please start again.' : '',
                status: $challengeExpired ? 401 : 200,
                phase: $challenge?->phase->value ?? 'password',
            );
        }

        $post = $this->request->getPost();
        $field = static fn(string $name): string => is_string($value = $post->get($name, '')) ? $value : '';
        $username = trim($field('username'));
        $csrf = UserSession::get('csrf');

        if (!is_string($csrf) || !hash_equals($csrf, $field('csrf'))) {
            if ($challenge?->phase === LoginChallengePhase::Enrolment) {
                return $this->enrolmentForm($challenge, 'The form has expired, please try again.', 403);
            }

            return $this->loginForm(
                username: $username,
                message: 'The form has expired, please try again.',
                status: 403,
                phase: $challenge?->phase->value ?? 'password',
            );
        }
        if ($challengeExpired) {
            return $this->loginForm(username: $username, message: 'The login challenge expired. Please start again.', status: 401);
        }

        $users = $this->serviceManager->get(UsersTable::class);
        if ($challenge !== null) {
            if ($challenge->phase === LoginChallengePhase::Enrolment) {
                $user = $users->fetch($challenge->userId);
                if (!$user instanceof User) {
                    LoginChallenge::clear();

                    return $this->loginForm(message: 'The account could not be found. Start login again.', status: 401);
                }
                if ($user->token !== null && $user->token !== '') {
                    LoginChallenge::clear();

                    return $this->loginForm(message: 'Authenticator enrolment changed. Start login again.', status: 409);
                }
                if ($challenge->secret === null || $challenge->secret === '') {
                    LoginChallenge::clear();

                    return $this->loginForm(message: 'Authenticator enrolment expired. Start login again.', status: 409);
                }

                $otpAuthenticator = new OtpAuthenticator($users, new OtpAttemptLimiter(UsersTable::$db));
                if ($otpAuthenticator->isLocked($challenge->userId)) {
                    return $this->enrolmentForm(
                        challenge: $challenge,
                        message: 'Too many codes were entered. Try again after the lock expires.',
                        status: 429,
                    );
                }
                if (!$otpAuthenticator->verifyPendingSecret(
                    userId: $challenge->userId,
                    secret: $challenge->secret,
                    code: $field('code'),
                    account: $user->username,
                )) {
                    return $this->enrolmentForm(challenge: $challenge, message: 'The authenticator code is invalid.', status: 401);
                }
                if (!$users->enrolTokenIfEmpty($challenge->userId, $challenge->secret)) {
                    LoginChallenge::clear();

                    return $this->loginForm(message: 'Authenticator enrolment changed. Start login again.', status: 409);
                }

                return $this->completeLogin($user, $home);
            }

            $otpAuthenticator = new OtpAuthenticator($users, new OtpAttemptLimiter(UsersTable::$db));
            if ($otpAuthenticator->isLocked($challenge->userId)) {
                return $this->loginForm(message: 'Too many codes were entered. Try again after the lock expires.', status: 429, phase: 'otp');
            }

            $user = $otpAuthenticator->verify($challenge->userId, $field('code'));
            if ($user === null) {
                return $this->loginForm(message: 'The authenticator code is invalid.', status: 401, phase: 'otp');
            }

            return $this->completeLogin($user, $home);
        }

        $user = new Authenticator($users)->authenticate($username, $field('password'));
        if ($user === null) return $this->loginForm(username: $username, message: 'Invalid username or password.', status: 401);
        if ($user->id === null) return $this->loginForm(username: $username, message: 'Invalid username or password.', status: 401);

        UserSession::regenerate();
        $phase = $user->token === null || $user->token === ''
            ? LoginChallengePhase::Enrolment
            : LoginChallengePhase::Otp;
        $secret = $phase === LoginChallengePhase::Enrolment
            ? (new Token(name: $user->username))->token
            : null;
        LoginChallenge::create(userId: $user->id, phase: $phase, secret: $secret)->store();
        UserSession::set('csrf', bin2hex(random_bytes(32)));

        return $phase === LoginChallengePhase::Enrolment
            ? $this->enrolmentForm(challenge: LoginChallenge::current() ?? throw new RuntimeException('The enrolment challenge was not stored.'))
            : $this->loginForm(username: $username, phase: $phase->value);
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
     * @param string $phase    Login form phase.
     * @param string|null $qrImage Enrolment QR data URI.
     *
     * @return HtmlModel
     *
     * @throws \Throwable If the session operation fails.
     */
    private function loginForm(
        string $username = '',
        string $message = '',
        int $status = 200,
        string $phase = 'password',
        ?string $qrImage = null,
    ): HtmlModel {
        $csrf = UserSession::get('csrf');
        if (!is_string($csrf) || $csrf === '') {
            $csrf = bin2hex(random_bytes(32));
            UserSession::set('csrf', $csrf);
        }

        return new HtmlModel(
            ['username' => $username, 'message' => $message, 'csrf' => $csrf, 'phase' => $phase, 'qrImage' => $qrImage],
            ['status' => $status, 'headers' => ['Cache-Control' => 'no-store']],
        );
    }

    /**
     * Builds a non-cacheable QR enrolment form from the server-held secret.
     *
     * @param LoginChallenge $challenge Current enrolment challenge.
     * @param string $message Form status message.
     * @param int $status HTTP response status.
     *
     * @return HtmlModel
     *
     * @throws \Throwable If the database, QR generator or session operation fails.
     */
    private function enrolmentForm(LoginChallenge $challenge, string $message = '', int $status = 200): HtmlModel {
        if ($challenge->secret === null || $challenge->secret === '') {
            LoginChallenge::clear();

            return $this->loginForm(message: 'Authenticator enrolment expired. Start login again.', status: 409);
        }

        $user = $this->serviceManager->get(UsersTable::class)->fetch($challenge->userId);
        if (!$user instanceof User || ($user->token !== null && $user->token !== '')) {
            LoginChallenge::clear();

            return $this->loginForm(message: 'Authenticator enrolment changed. Start login again.', status: 409);
        }

        $token = new Token(token: $challenge->secret, name: $user->username);

        return $this->loginForm(
            username: $user->username,
            message: $message,
            status: $status,
            phase: LoginChallengePhase::Enrolment->value,
            qrImage: $token->getImageBase64(),
        );
    }

    /**
     * Completes the authenticated session after successful OTP verification.
     *
     * @param User $user Verified user.
     * @param Response $response Login redirect.
     *
     * @return Response
     *
     * @throws \Throwable If the session operation fails.
     */
    private function completeLogin(User $user, Response $response): Response {
        LoginChallenge::clear();
        UserSession::delete('csrf');
        UserSession::regenerate();
        UserSession::set('uid', $user->id);
        UserSession::flash('notice', "Welcome $user->name!");

        return $response;
    }
}
