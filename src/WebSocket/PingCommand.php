<?php

declare(strict_types=1);

/*
 * Inane: Rebecca
 *
 * Rebecca WebSocket server.
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.5
 *
 * @author   Philip Michael Raab <philip@cathedral.co.za>
 * @package  inanepain\rebecca
 * @category rebecca
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

namespace Knot\WebSocket;

use Inane\Rebecca\{
    Client,
    Command\Command};
use Inane\Stdlib\{
    Array\OptionsInterface,
    Exception\JsonException,
    Json,
    Options};
use Swoole\WebSocket\{
    Frame,
    Server};

/**
 * Example: Ping Command (Rank 0 - Available to all)
 */
class PingCommand extends Command {
    /**
     * Indicates that the response should be returned in JSON format.
     *
     * @var int
     */
    public const int RETURN_JSON = 0;

    /**
     * Constant used to indicate a return frame.
     *
     * @var int
     */
    public const int RETURN_FRAME = 1;

    /**
     * Indicates that the response should be returned in JSON format.
     *
     * @var int
     */
    public static int $returnType = self::RETURN_JSON;

    /**
     * Constructs a new PingCommand instance.
     *
     * @param int $rank The rank of the command, used to determine command availability. Default is 0 (available to all).
     */
    public function __construct(int $rank = 0) {
        parent::__construct($rank);
    }

    /**
     * Returns the name of the command.
     *
     * @return string
     */
    public function getName(): string {
        return 'ping';
    }

    /**
     * Returns the description of the command.
     *
     * @return string
     */
    public function getDescription(): string {
        return 'Responds with pong';
    }

    /**
     * Executes a pong response for the given client.
     *
     * @param Server                      $server The server instance used to push data back to the client.
     * @param Client                      $client The client connection for which the pong response is generated.
     * @param null|array|OptionsInterface $data   Optional data used to determine the type of pong response.
     *
     * @return void
     * @throws JsonException
     */
    public function execute(Server $server, Client $client, null|array|OptionsInterface $data = null): void {
        if (! $data instanceof OptionsInterface)
            $data = new Options($data);

        $type = $data->type ?? self::$returnType;

        $pongFrame = match ($type) {
            self::RETURN_FRAME => (static function (): Frame {
                $f = new Frame;
                $f->opcode = WEBSOCKET_OPCODE_PONG;
                return $f;
            })(),
            default => Json::encode([
                'command'   => 'pong',
                'timestamp' => microtime(true),
            ]),
        };

        $server->push($client->fd, $pongFrame);
    }
}
