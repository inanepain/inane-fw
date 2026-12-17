<?php

/**
 * DownloaderCommands
 *
 * Inane Library
 *
 * $Id$
 *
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
use Inane\Console\Command\Option;

/**
 * DownloaderCommands
 *
 * inane-fw
 *
 * @version 0.1.0
 */
class DownloaderCommands {
    /**
     * Download every image from a PornPix gallery page.
     *
     * @param string      $url        Gallery page URL.
     * @param null|string $outputRoot Root directory the gallery folder is created in.
     * @param bool        $ignoreCache Download even if the URL is already cached.
     *
     * @return int Exit code, 0 on success.
     *
     * @throws \InvalidArgumentException If the URL is not a valid HTTP(S) URL.
     * @throws \RuntimeException If the page cannot be fetched, parsed or written to disk.
     */
    #[Command('download:pornpix', 'Download PornPix', ['dp'])]
    public function downloadPornPix(
        #[Argument('Gallery URL', required: true)]
        string $url,
        #[Argument('Output root', required: false, default: 'gallery')]
        ?string $outputRoot = 'gallery',
        #[Option('ignore-cache', 'i', 'Ignore the download cache', valueless: true)]
        bool $ignoreCache = false,
    ): int {
        // Downloader creates the gallery folder under the output root and saves each image.
        new PornPixDownloader($outputRoot, ignoreCache: $ignoreCache)->downloadImagesFromPage($url);
        // Failures surface as exceptions, so reaching here means success.
        return 0;
    }
}
