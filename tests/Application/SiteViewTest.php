<?php
declare(strict_types=1);

namespace Knot\Tests\Application;

use Closure;
use Inane\Http\Request;
use Inane\Routing\RouteMatch;
use Inane\Routing\Router;
use Inane\View\Model\HtmlModel;
use Inane\View\Renderer\PhpRenderer;
use Inane\View\ViewManager;
use Knot\Application\SiteView;
use Knot\Web\DeveloperController;
use Knot\Web\MainController;
use Knot\Web\UserController;
use PHPUnit\Framework\TestCase;

/**
 * Covers the site's nested view tree and HTTP metadata.
 */
final class SiteViewTest extends TestCase {
    /**
     * Renders the shared layout and escapes page and flash values.
     *
     * @throws \Throwable
     */
    public function testNestedHome(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        $route = $this->match($router, '/');
        $model = new HtmlModel(['developer' => '<script>bad</script>']);
        $view = $this->view();
        $response = $view->render(model: $model, route: $route, router: $router, notice: '<b>Welcome</b>');
        $html = (string)$response->getBody();

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('text/html; charset=UTF-8', $response->getHeaderLine('Content-Type'));
        self::assertStringContainsString('<!DOCTYPE html>', $html);
        self::assertStringContainsString('<header', $html);
        self::assertStringContainsString('<nav', $html);
        self::assertStringContainsString('<footer', $html);
        self::assertStringContainsString('aria-current="page"', $html);
        self::assertStringContainsString('href="/view/example"', $html);
        self::assertStringContainsString('class="navbar lg:navbar-expand"', $html);
        self::assertStringContainsString('<dialog class="drawer drawer-end" id="siteNav"', $html);
        self::assertStringContainsString('data-bs-toggle="menu"', $html);
        self::assertStringContainsString('>Developer ▾</button>', $html);
        self::assertStringContainsString('>Response: JSON</a>', $html);
        self::assertStringContainsString('>Response: Text</a>', $html);
        self::assertStringContainsString('href="/login"', $html);
        self::assertStringContainsString('&lt;script&gt;bad&lt;/script&gt;', $html);
        self::assertStringContainsString('&lt;b&gt;Welcome&lt;/b&gt;', $html);
        self::assertStringNotContainsString('<script>bad</script>', $html);
        self::assertSame(['developer' => '<script>bad</script>'], $model->variables);
        self::assertSame($html, (string)$view->render(model: $model, route: $route, router: $router, notice: '<b>Welcome</b>')->getBody());
    }

    /**
     * Groups download links and filters the dropdown by route access.
     *
     * @throws \Throwable
     */
    public function testDownloadsMenu(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        $route = $this->match($router, '/');

        $html = (string)$this->view()->render(new HtmlModel(), $route, $router)->getBody();
        self::assertSame(1, substr_count($html, '>Downloads ▾</button>'));
        self::assertSame(1, preg_match('~>Downloads ▾</button>\s*<div class="menu">(.*?)</div>~s', $html, $matches));
        $downloadsMenu = $matches[1] ?? '';
        self::assertStringContainsString('href="/store/osx"', $downloadsMenu);
        self::assertStringContainsString('href="/store/qsp"', $downloadsMenu);

        $html = (string)$this->view(static fn(string $route): bool => $route !== 'download-qsp')
            ->render(new HtmlModel(), $route, $router)->getBody();
        self::assertStringContainsString('>Downloads ▾</button>', $html);
        self::assertStringContainsString('href="/store/osx"', $html);
        self::assertStringNotContainsString('href="/store/qsp"', $html);

        $html = (string)$this->view(static fn(string $route): bool => !in_array($route, ['download', 'download-qsp'], true))
            ->render(new HtmlModel(), $route, $router)->getBody();
        self::assertStringNotContainsString('>Downloads ▾</button>', $html);
        self::assertStringNotContainsString('href="/store/osx"', $html);
        self::assertStringNotContainsString('href="/store/qsp"', $html);
    }

    /**
     * Uses route-derived templates for item, session and logout pages.
     *
     * @throws \Throwable
     */
    public function testRoutePages(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        foreach (['/view/example', '/session', '/logout'] as $path) {
            $route = $this->match($router, $path);
            $response = $this->view()->render(new HtmlModel($route->params), $route, $router);
            self::assertStringContainsString('<main', (string)$response->getBody());
            self::assertStringContainsString('<h2>', (string)$response->getBody());
        }
    }

    /**
     * Resolves the remaining moved controller pages from the pages directory.
     *
     * @return void
     *
     * @throws \Throwable
     */
    public function testMovedControllerPages(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        $pages = [
            ['/widgets', [], 'Widgets'],
            ['/login', ['username' => 'Ada', 'message' => '', 'csrf' => 'token'], 'Login'],
            ['/profile', [
                'name' => 'Ada',
                'username' => 'ada',
                'email' => 'ada@example.test',
                'department' => 'Engineering',
                'departmentDesc' => 'Engineering team',
                'role' => 'editor',
                'groups' => 'users',
            ], 'Profile'],
        ];

        foreach ($pages as [$path, $variables, $expected]) {
            $route = $this->match($router, $path);
            $response = $this->view()->render(new HtmlModel($variables), $route, $router);

            self::assertStringContainsString($expected, (string)$response->getBody());
        }

        self::assertFileExists(dirname(__DIR__, 2) . '/views/pages/Main/info.phtml');
    }

    /**
     * Marks both the current menu item and its parent menu as active.
     *
     * @throws \Throwable
     */
    public function testActiveMenu(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        $route = $this->match($router, '/view/example');
        $html = (string)$this->view()->render(new HtmlModel($route->params), $route, $router)->getBody();

        self::assertStringContainsString('<button class="nav-link active" type="button" data-bs-toggle="menu"', $html);
        self::assertStringContainsString('<a class="menu-item active" href="/view/example" aria-current="page">', $html);
    }

    /**
     * Renders the controller's QR data URI as a valid PNG source.
     *
     * @throws \Throwable
     */
    public function testItemQrImage(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        $route = $this->match($router, '/view/example');
        $controller = new \ReflectionClass(MainController::class)->newInstanceWithoutConstructor();
        $response = $this->view()->render($controller->viewTask($route->params), $route, $router);
        self::assertSame(1, preg_match('/src="data:image\/png;base64,([A-Za-z0-9+\/=]+)"/', (string)$response->getBody(), $matches));
        self::assertStringStartsWith("\x89PNG\r\n\x1a\n", base64_decode($matches[1], true));
    }

    /**
     * Retains explicit status codes and headers whilst rendering HTML.
     *
     * @throws \Throwable
     */
    public function testResponseMetadata(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        $model = new HtmlModel(variables: [''], options: ['status' => 404, 'headers' => ['X-Test' => 'retained']]);
        $response = $this->view()->render($model, $this->match($router, '/'), $router);
        self::assertSame(404, $response->getStatusCode());
        self::assertSame('retained', $response->getHeaderLine('X-Test'));
        self::assertStringContainsString('<!DOCTYPE html>', (string)$response->getBody());
    }

    /**
     * Preserves options and named children for a standalone page.
     *
     * @throws \Throwable
     */
    public function testStandaloneModel(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        $model = new HtmlModel(options: ['template' => 'Main/home', 'useLayout' => false, 'headers' => ['X-Test' => 'retained']]);
        $response = $this->view()->render($model, $this->match($router, '/'), $router);

        self::assertStringContainsString('<h2>Welcome', (string)$response->getBody());
        self::assertStringNotContainsString('<footer', (string)$response->getBody());
        self::assertStringNotContainsString('<!DOCTYPE html>', (string)$response->getBody());
        self::assertSame('retained', $response->getHeaderLine('X-Test'));
    }

    /**
     * Redirects without resolving a template or consuming view content.
     *
     * @throws \Throwable
     */
    public function testRedirect(): void {
        $router = new Router([MainController::class, UserController::class, DeveloperController::class]);
        $model = new HtmlModel(options: ['template' => 'missing', 'headers' => ['Location' => '/'], 'useLayout' => false]);
        $response = $this->view()->render($model, $this->match($router, '/login'), $router);

        self::assertSame(302, $response->getStatusCode());
        self::assertSame('/', $response->getHeaderLine('Location'));
        self::assertSame('', (string)$response->getBody());
    }

    /**
     * Creates the configured site renderer.
     *
     * @return SiteView
     *
     * @throws \Throwable
     */
    private function view(?Closure $isAllowed = null): SiteView {
        return new SiteView(new ViewManager(new PhpRenderer(dirname(__DIR__, 2) . '/views')), 'layouts/site', $isAllowed);
    }

    /**
     * Matches a controller route.
     *
     * @param Router $router Site router.
     * @param string $path Request path.
     *
     * @return RouteMatch
     *
     * @throws \Throwable
     */
    private function match(Router $router, string $path): RouteMatch {
        $route = $router->match(new Request(method: 'GET', uri: 'http://localhost' . $path));
        self::assertNotNull($route);

        return $route;
    }
}
