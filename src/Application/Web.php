<?php

/**
 * Framework
 *
 * Inane Library
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.5
 *
 * @author   Philip Michael Raab <philip@cathedral.co.za>
 * @package  inanepain\fw
 * @category fw
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types=1);

namespace Knot\Application;

use Inane\Config\Config;
use Inane\Db\Adapter\Adapter;
use Inane\Db\Table\AbstractTable;
use Inane\Http\Response;
use Inane\Mvc\Application\AbstractWeb;
use Inane\View\Model\ViewModelInterface;
use Knot\Session\UserSession;
use Throwable;

use function array_any;
use function array_keys;
use function strcasecmp;

/**
 * The web application.
 *
 * Adds the database, session handling and the site layout to the library base.
 *
 * @version $Version$
 */
class Web extends AbstractWeb {
    use ConfiguresSession;

    /**
     * The singleton instance of the application.
     */
    private static Web $instance;

    /**
     * Site layout renderer.
     */
    protected SiteView $view;

    /**
     * Gets the instance of the application.
     *
     * @return Web The application instance.
     *
     * @throws Throwable If configuration loading or application initialisation fails.
     */
    public static function instance(): self {
        // Create the application lazily on first access.
        if (!isset(self::$instance)) self::$instance = new Web(Config::fromConfigFile());

        return self::$instance;
    }

    /**
     * @inheritDoc
     *
     * Also creates the site layout renderer.
     */
    protected function bootstrap(): void {
        parent::bootstrap();

        // The layout comes from the view section of the config.
        $this->view = new SiteView($this->viewManager, $this->config->view->layout);
    }

    /**
     * @inheritDoc
     */
    protected function configureServices(): void {
        // Give all table classes access to the shared database adapter.
        AbstractTable::$db = $this->serviceManager->get(Adapter::class);
    }

    /**
     * @inheritDoc
     *
     * Wraps the model in the site layout, passing the flash notice along.
     */
    protected function renderModel(ViewModelInterface $model): Response {
        return $this->view->render(
            model : $model,
            route : $this->routeMatch,
            router: $this->router,
            // Preserve flash notices for the destination of a redirect.
            notice: array_any(array_keys($model->headers), static fn(string $name): bool => strcasecmp($name, 'Location') === 0)
                ? '' : (string)UserSession::getFlash('notice', ''),
        );
    }
}
