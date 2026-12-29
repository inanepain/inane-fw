<?php

declare(strict_types=1);

namespace Knot\Tests\Application;

use Inane\Auth\TwoFactor\OneTimePin;
use Inane\Db\Adapter\Adapter;
use Inane\Http\Request;
use Inane\Http\Response;
use Inane\Mvc\RequestContext;
use Inane\Routing\RouteMatch;
use Inane\Routing\Router;
use Inane\ServiceManager\ServiceManager;
use Inane\Stdlib\Options;
use Inane\View\Model\HtmlModel;
use Inane\View\Renderer\PhpRenderer;
use Inane\View\ViewManager;
use Knot\Application\SiteView;
use Knot\Db\Entity\User;
use Knot\Db\Table\UsersTable;
use Knot\Session\LoginChallenge;
use Knot\Session\LoginChallengePhase;
use Knot\Session\OtpAttemptLimiter;
use Knot\Session\UserSession;
use Knot\Web\UserController;
use PHPUnit\Framework\TestCase;

/**
 * Covers the password and OTP login transitions.
 */
final class UserControllerLoginTest extends TestCase {
    private UsersTable $users;
    private ServiceManager $services;

    /**
     * Creates an in-memory SQLite user store and request service manager.
     *
     * @return void
     *
     * @throws \Throwable
     */
    protected function setUp(): void {
        UsersTable::$db = new Adapter(['driver' => 'sqlite', 'dbname' => ':memory:']);
        UsersTable::$db->getDriver()->exec(file_get_contents(dirname(__DIR__, 2) . '/source/database/inane-fw/main/users.sql'));
        UsersTable::$db->getDriver()->exec(file_get_contents(dirname(__DIR__, 2) . '/source/database/inane-fw/main/otp_attempts.sql'));
        $this->users = new UsersTable();
        $this->services = ServiceManager::createServiceManager(new Options(['db' => true]));
        $this->services->getConfig()->set('db', true);
        $this->services->register(UsersTable::class, fn(): UsersTable => $this->users);
        UserSession::clear();
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_POST = [];
        $_GET = [];
    }

    /**
     * Password verification creates a challenge and only a valid OTP sets uid.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testSessionIsGrantedOnlyAfterOtpVerification(): void {
        $token = str_repeat('A', 32);
        $user = $this->createUser('two-factor', $token);
        UserSession::set('csrf', 'password-csrf');
        $preChallengeSessionId = UserSession::id();

        $passwordResponse = $this->post([
            'username' => $user->username,
            'password' => 'correct-password',
            'csrf' => 'password-csrf',
        ]);

        self::assertInstanceOf(HtmlModel::class, $passwordResponse);
        self::assertSame('otp', $passwordResponse->getVariable('phase'));
        self::assertSame('no-store', $passwordResponse->headers['Cache-Control']);
        $otpForm = $this->renderLoginPage($passwordResponse);
        self::assertStringContainsString('name="code"', (string) $otpForm->getBody());
        self::assertStringContainsString('autocomplete="one-time-code"', (string) $otpForm->getBody());
        self::assertSame('no-store', $otpForm->getHeaderLine('Cache-Control'));
        self::assertFalse(UserSession::has('uid'));
        self::assertSame($user->id, LoginChallenge::current()?->userId);
        $otpSessionId = UserSession::id();
        self::assertNotSame($preChallengeSessionId, $otpSessionId);
        $otpCsrf = UserSession::get('csrf');
        self::assertNotSame('password-csrf', $otpCsrf);

        $code = OneTimePin::fromTokenKey($token, $user->username)->getOTP();
        $otpResponse = $this->post(['csrf' => $otpCsrf, 'code' => $code]);

        self::assertInstanceOf(Response::class, $otpResponse);
        self::assertSame(302, $otpResponse->getStatusCode());
        self::assertSame('/', $otpResponse->getHeaderLine('Location'));
        self::assertSame('no-store', $otpResponse->getHeaderLine('Cache-Control'));
        self::assertNotSame($otpSessionId, UserSession::id());
        self::assertSame($user->id, UserSession::get('uid'));
        self::assertNull(LoginChallenge::current());
        self::assertFalse(UserSession::has('csrf'));
    }

    /**
     * Invalid codes and CSRF tokens never grant a session.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testInvalidOtpAndCsrfDoNotGrantSession(): void {
        $this->createUser('two-factor', str_repeat('A', 32));
        UserSession::set('csrf', 'password-csrf');
        $this->post(['username' => 'two-factor', 'password' => 'correct-password', 'csrf' => 'password-csrf']);

        $invalid = $this->post(['csrf' => UserSession::get('csrf'), 'code' => '123']);
        self::assertInstanceOf(HtmlModel::class, $invalid);
        self::assertSame(401, $invalid->status);
        self::assertFalse(UserSession::has('uid'));
        self::assertNotNull(LoginChallenge::current());

        $csrfFailure = $this->post(['csrf' => 'wrong-csrf', 'code' => '123456']);
        self::assertInstanceOf(HtmlModel::class, $csrfFailure);
        self::assertSame(403, $csrfFailure->status);
        self::assertFalse(UserSession::has('uid'));
    }

    /**
     * An empty token starts enrolment instead of granting a user session.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEmptyTokenStartsEnrolmentChallenge(): void {
        $user = $this->createUser('enrolment', null);
        UserSession::set('csrf', 'password-csrf');

        $response = $this->post([
            'username' => $user->username,
            'password' => 'correct-password',
            'csrf' => 'password-csrf',
        ]);

        self::assertInstanceOf(HtmlModel::class, $response);
        self::assertSame('enrolment', $response->getVariable('phase'));
        self::assertIsString($response->getVariable('qrImage'));
        self::assertNotSame('', $response->getVariable('qrImage'));
        self::assertSame('no-store', $response->headers['Cache-Control']);
        $rendered = $this->renderLoginPage($response);
        $html = (string) $rendered->getBody();
        self::assertStringContainsString('Authenticator setup QR code', $html);
        self::assertStringContainsString('name="code"', $html);
        self::assertStringContainsString('autocomplete="one-time-code"', $html);
        self::assertSame('no-store', $rendered->getHeaderLine('Cache-Control'));
        self::assertFalse(UserSession::has('uid'));
        $challenge = LoginChallenge::current();
        self::assertSame($user->id, $challenge?->userId);
        self::assertNotNull($challenge?->secret);
        self::assertNull($this->users->fetch((int) $user->id)->token);
    }

    /**
     * Enrolment retries retain one secret and save it only after a valid code.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEnrolmentRetriesAndConfirmsTokenBeforeLogin(): void {
        $user = $this->createUser('enrolment', null);
        UserSession::set('csrf', 'password-csrf');
        $this->post(['username' => $user->username, 'password' => 'correct-password', 'csrf' => 'password-csrf']);
        $secret = LoginChallenge::current()?->secret;
        self::assertNotNull($secret);

        $invalid = $this->post(['csrf' => UserSession::get('csrf'), 'code' => 'invalid']);
        self::assertInstanceOf(HtmlModel::class, $invalid);
        self::assertSame($secret, LoginChallenge::current()?->secret);
        self::assertNull($this->users->fetch((int) $user->id)->token);
        self::assertFalse(UserSession::has('uid'));

        $code = OneTimePin::fromTokenKey($secret, $user->username)->getOTP();
        $verified = $this->post(['csrf' => UserSession::get('csrf'), 'code' => $code]);

        self::assertInstanceOf(Response::class, $verified);
        self::assertSame($secret, $this->users->fetch((int) $user->id)->token);
        self::assertSame($user->id, UserSession::get('uid'));
        self::assertNull(LoginChallenge::current());
    }

    /**
     * An empty token follows the same confirmed enrolment path as a null token.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEmptyStringTokenCanBeEnrolled(): void {
        $user = $this->createUser('empty-token', '');
        UserSession::set('csrf', 'password-csrf');
        $response = $this->post(['username' => $user->username, 'password' => 'correct-password', 'csrf' => 'password-csrf']);
        self::assertInstanceOf(HtmlModel::class, $response);
        self::assertSame('enrolment', $response->getVariable('phase'));
        $secret = LoginChallenge::current()?->secret;
        self::assertNotNull($secret);

        $code = OneTimePin::fromTokenKey($secret, $user->username)->getOTP();
        $verified = $this->post(['csrf' => UserSession::get('csrf'), 'code' => $code]);

        self::assertInstanceOf(Response::class, $verified);
        self::assertSame($secret, $this->users->fetch((int) $user->id)->token);
        self::assertSame($user->id, UserSession::get('uid'));
        self::assertNull(LoginChallenge::current());
    }

    /**
     * A concurrent enrolment clears the pending challenge without signing in.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testConcurrentEnrolmentRestartsLogin(): void {
        $user = $this->createUser('enrolment-race', '');
        UserSession::set('csrf', 'password-csrf');
        $this->post(['username' => $user->username, 'password' => 'correct-password', 'csrf' => 'password-csrf']);
        $secret = LoginChallenge::current()?->secret;
        self::assertNotNull($secret);
        self::assertTrue($this->users->enrolTokenIfEmpty(id: (int) $user->id, token: 'RACEDSECRET234567'));

        $code = OneTimePin::fromTokenKey($secret, $user->username)->getOTP();
        $response = $this->post(['csrf' => UserSession::get('csrf'), 'code' => $code]);

        self::assertInstanceOf(HtmlModel::class, $response);
        self::assertSame(409, $response->status);
        self::assertSame('RACEDSECRET234567', $this->users->fetch((int) $user->id)->token);
        self::assertFalse(UserSession::has('uid'));
        self::assertNull(LoginChallenge::current());
    }

    /**
     * An enrolment CSRF failure keeps the same secret and renders its QR again.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testEnrolmentCsrfFailureRetainsQrChallenge(): void {
        $user = $this->createUser('enrolment-csrf', null);
        UserSession::set('csrf', 'password-csrf');
        $this->post(['username' => $user->username, 'password' => 'correct-password', 'csrf' => 'password-csrf']);
        $secret = LoginChallenge::current()?->secret;
        self::assertNotNull($secret);

        $response = $this->post(['csrf' => 'wrong-csrf', 'code' => '123456']);

        self::assertInstanceOf(HtmlModel::class, $response);
        self::assertSame(403, $response->status);
        self::assertIsString($response->getVariable('qrImage'));
        self::assertSame($secret, LoginChallenge::current()?->secret);
        self::assertFalse(UserSession::has('uid'));
    }

    /**
     * An expired password challenge is cleared and cannot grant a session.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testExpiredChallengeCannotGrantSession(): void {
        $this->createUser('expired', str_repeat('A', 32));
        UserSession::set('csrf', 'otp-csrf');
        (new LoginChallenge(userId: 1, phase: LoginChallengePhase::Otp, expiresAt: time() - 1))->store();

        $response = $this->post(['csrf' => 'otp-csrf', 'code' => '123456']);

        self::assertInstanceOf(HtmlModel::class, $response);
        self::assertSame(401, $response->status);
        self::assertFalse(UserSession::has('uid'));
        self::assertNull(LoginChallenge::current());
    }

    /**
     * Logout removes an outstanding password challenge and session state.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testLogoutClearsPendingChallenge(): void {
        UserSession::set('uid', 1);
        UserSession::set('csrf', 'csrf');
        LoginChallenge::create(
            userId: 1,
            phase: LoginChallengePhase::Enrolment,
            secret: 'PENDINGSECRET234567',
        )->store();
        $request = new Request(method: 'GET', uri: 'http://localhost/logout');
        $router = new Router([UserController::class]);
        $route = $router->match($request);
        self::assertInstanceOf(RouteMatch::class, $route);
        $context = new UserControllerTestContext(
            $route,
            $request,
            new Response(),
            new ViewManager(new PhpRenderer(dirname(__DIR__, 2) . '/views')),
        );
        $this->services->register(RequestContext::class, static fn(): RequestContext => $context);

        (new UserController())->logoutTask($route->params);

        self::assertFalse(UserSession::has('uid'));
        self::assertNull(LoginChallenge::current());
    }

    /**
     * Lockout persists when a challenge expires and a new session challenge starts.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testLockoutSurvivesChallengeExpiryAndRestart(): void {
        $user = $this->createUser('locked', str_repeat('A', 32));
        $limiter = new OtpAttemptLimiter(UsersTable::$db);
        foreach (range(1, 5) as $_) $limiter->recordFailure((int) $user->id);
        UserSession::set('csrf', 'password-csrf');

        $this->post(['username' => $user->username, 'password' => 'correct-password', 'csrf' => 'password-csrf']);
        $firstCsrf = UserSession::get('csrf');
        $locked = $this->post(['csrf' => $firstCsrf, 'code' => '123456']);
        self::assertInstanceOf(HtmlModel::class, $locked);
        self::assertSame(429, $locked->status);
        self::assertFalse(UserSession::has('uid'));

        (new LoginChallenge(userId: (int) $user->id, phase: LoginChallengePhase::Otp, expiresAt: time() - 1))->store();
        $expired = $this->post(['csrf' => $firstCsrf, 'code' => '123456']);
        self::assertInstanceOf(HtmlModel::class, $expired);
        self::assertSame(401, $expired->status);
        self::assertNull(LoginChallenge::current());

        $this->post(['username' => $user->username, 'password' => 'correct-password', 'csrf' => $firstCsrf]);
        $restarted = $this->post(['csrf' => UserSession::get('csrf'), 'code' => '123456']);
        self::assertInstanceOf(HtmlModel::class, $restarted);
        self::assertSame(429, $restarted->status);
        self::assertSame(5, (int) UsersTable::$db->getDriver()->query('SELECT failed_attempts FROM otp_attempts WHERE user_id = 1')->fetchColumn());
    }

    /**
     * Builds and dispatches a controller POST request.
     *
     * @param array<string, string> $post Form values.
     *
     * @return HtmlModel|Response
     *
     * @throws \Throwable If route or controller setup fails.
     */
    private function post(array $post): HtmlModel|Response {
        $_POST = $post;
        $request = new Request(method: 'POST', uri: 'http://localhost/login');
        $router = new Router([UserController::class]);
        $route = $router->match($request);
        self::assertInstanceOf(RouteMatch::class, $route);
        $context = new UserControllerTestContext(
            $route,
            $request,
            new Response(),
            new ViewManager(new PhpRenderer(dirname(__DIR__, 2) . '/views')),
        );
        $this->services->register(RequestContext::class, static fn(): RequestContext => $context);

        return (new UserController())->loginTask($route->params);
    }

    /**
     * Renders a login model without the site layout.
     *
     * @param HtmlModel $model Login page model.
     *
     * @return Response Rendered response.
     *
     * @throws \Throwable If route matching or rendering fails.
     */
    private function renderLoginPage(HtmlModel $model): Response {
        $router = new Router([UserController::class]);
        $route = $router->match(new Request(method: 'GET', uri: 'http://localhost/login'));
        self::assertInstanceOf(RouteMatch::class, $route);
        $model->setOption('template', 'User/login');
        $model->useLayout = false;

        return (new SiteView(new ViewManager(new PhpRenderer(dirname(__DIR__, 2) . '/views')), 'layouts/site'))
            ->render($model, $route, $router);
    }

    /**
     * Inserts a password-hashed user.
     *
     * @param string $username User name.
     * @param string|null $token Authenticator secret.
     *
     * @return User
     *
     * @throws \Throwable If the database insert fails.
     */
    private function createUser(string $username, ?string $token): User {
        return $this->users->insert(new User([
            'username' => $username,
            'password' => password_hash('correct-password', PASSWORD_DEFAULT),
            'token' => $token,
            'name' => $username,
            'email' => $username . '@example.com',
        ]));
    }
}

/**
 * Test request context for controller dispatch.
 */
final readonly class UserControllerTestContext implements RequestContext {
    /**
     * @param RouteMatch $routeMatch Matched login route.
     * @param Request $request Incoming test request.
     * @param Response $response Response under construction.
     * @param ViewManager $manager Renderer service.
     */
    public function __construct(
        public RouteMatch $routeMatch,
        public Request $request,
        public Response $response,
        private ViewManager $manager,
    ) {
    }

    /**
     * Provides the view manager required by the request context contract.
     *
     * @return ViewManager
     */
    public function viewManager(): ViewManager {
        return $this->manager;
    }
}
