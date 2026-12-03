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

declare(strict_types = 1);

namespace Knot\Application;

use Inane\Config\ConfigAware\ConfigAwareAttribute;
use Inane\Config\ConfigAware\ConfigAwareTrait;
use Inane\Http\Request;
use Inane\Http\Response;
use Inane\Routing\RouteMatch;
use Inane\ServiceManager\ServiceManager;
use Throwable;

/**
 * Base class for application controllers.
 *
 * Provides access to the current route match, request, response and service manager.
 */
#[ConfigAwareAttribute(false)]
abstract class AbstractController {
    use ConfigAwareTrait;

    //#region Properties

    /**
     * Represents the route match information for the current request.
     *
     * @var RouteMatch $routeMatch
     */
    protected RouteMatch $routeMatch;

    /**
     * Represents the current request value.
     *
     * @var Request $request
     */
    protected Request $request;

    /**
     * Represents the current response value.
     *
     * @var Response $response
     */
    protected Response $response;

    /**
     * Manages access to application services and shared dependencies.
     *
     * @var ServiceManager $serviceManager
     */
    protected ServiceManager $serviceManager;

    //#endregion Properties

    /**
     * Constructor for the abstract controller.
     *
     * This method is responsible for initialising various components such as RouteMatch, Request,
     * Response, ServiceManager. It also calls an initialisation function to set up any custom
     * settings required by child classes that extend this AbstractController.
     *
     * @throws Throwable
     */
    public function __construct() {
        // Shared service container.
        $this->serviceManager = ServiceManager::getInstance();

        // Pull the per-request state from the running web application.
        $app = Web::instance();
        $this->routeMatch = $app->routeMatch;
        $this->request = $app->request;
        $this->response = $app->response;

        // Hook for child classes to perform their own setup.
        $this->initialise();
    }

    /**
     * Initialises the necessary settings or configurations required for the method's operation.
     *
     * Override this method in child classes to initialise the controller with custom settings.
     *
     * @return void
     *
     * @throws Throwable
     */
    protected function initialise(): void {
        // Intentionally empty; child classes may override.
    }
}
