<?php

/**
 * Framework
 *
 * Inane Library
 *
 * $Id$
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
 *
 * _version_ $version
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
 */
class Web extends AbstractWeb {
    use ConfiguresSession;

    private static Web $instance;

    /**
     * Site layout renderer.
     */
    protected SiteView $view;

    /**
     * Gets the instance of the application.
     *
     * @return Web
     *
     * @throws Throwable If configuration loading or application initialisation fails.
     */
    public static function instance(): self {
        if (!isset(self::$instance)) self::$instance = new Web(Config::fromConfigFile());

        return self::$instance;
    }

    /**
     * @inheritDoc
     */
    protected function bootstrap(): void {
        parent::bootstrap();

        $this->view = new SiteView($this->viewManager, $this->config->view->layout);
    }

    /**
     * @inheritDoc
     */
    protected function configureServices(): void {
        AbstractTable::$db = $this->serviceManager->get(Adapter::class);
    }

    /**
     * @inheritDoc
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
