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

use Inane\Dumper\Dumper;
use Inane\Mvc\AbstractController;
use Inane\Routing\Route;
use Inane\View\Model\JsonModel;
use Inane\View\Model\TextModel;

use function date;

use const DATE_ATOM;
use const PHP_VERSION;

/**
 * Handles the developer pages.
 *
 * @version $Version$
 */
class DeveloperController extends AbstractController {
    use IdentifiesUser;

    /**
     * Returns the developer information as JSON.
     *
     * @param array<string, mixed> $params Arbitrary matched route parameters.
     *
     * @return JsonModel
     *
     * @throws \Throwable If the database or session operation fails.
     */
    #[Route(path: '/developer/json', name: 'developer.json', extra: [
        'label' => 'Developer JSON',
        'title' => 'Developer JSON'
    ])]
    public function jsonTask(array $params): JsonModel {
        Dumper::$enabled = false;
        return new JsonModel($this->developerInfo());
    }

    /**
     * Returns the developer information as plain text.
     *
     * @param array<string, mixed> $params Arbitrary matched route parameters.
     *
     * @return TextModel
     *
     * @throws \Throwable If the database or session operation fails.
     */
    #[Route(path: '/developer/text', name: 'developer.text', extra: [
        'label' => 'Developer Text',
        'title' => 'Developer Text'
    ])]
    public function textTask(array $params): TextModel {
        Dumper::$enabled = false;
        return new TextModel($this->developerInfo());
    }

    /**
     * Collects the information shown on the developer pages.
     *
     * @return array{name: string, role: string, php: string, time: string}
     *
     * @throws \Throwable If the database or session operation fails.
     */
    private function developerInfo(): array {
        $user = $this->getIdentity();

        return [
            'name' => $user?->name ?? '',
            'role' => $user?->role->value ?? '',
            'php'  => PHP_VERSION,
            'time' => date(DATE_ATOM),
        ];
    }
}
