<?php

/**
 * DownloaderCommands
 *
 * Inane Library
 *
 * $Id$
 * $Date$
 *
 * PHP version 8.6
 *
 * @author   Philip Michael Raab <philip@inane.co.za>
 * @package  inanepain\downloader
 * @category downloader
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

namespace Knot\Downloader;

use Inane\Console\Command\Argument;
use Inane\Console\Command\Command;

/**
 * DownloaderCommands
 *
 * inane-fw
 *
 * @version 0.1.0 ${CARET}
 */
class DownloaderCommands {
    #[Command('download:pornpix', 'Download PornPix', ['dp'])]
    public function downloadPornPix(
        #[Argument('Gallery URL', required: true)]
        string $url,
        #[Argument('Output root', required: false, default: 'gallery')]
        ?string $outputRoot = 'gallery'
    ): int {
        new PornPixDownloader($outputRoot)->downloadImagesFromPage($url);
        return 0;
    }
}
